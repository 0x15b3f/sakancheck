<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Booking;
use App\Models\Contract;
use App\Models\Inspection;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'stats' => [
                'properties' => Property::count(),
                'pending' => Property::where('property_status', 'pending_review')->count(),
                'users' => User::count(),
                'bookings' => Booking::count(),
                'confirmed' => Booking::where('booking_status', 'confirmed')->count(),
                'payments_due' => Payment::where('payment_status', 'due')->sum('amount'),
            ],
            'queue' => Property::with(['owner', 'university'])->where('property_status', 'pending_review')->latest('id')->get(),
            'awaitingAdmin' => Booking::with(['property', 'renter'])->where('booking_status', 'owner_approved')->latest('id')->get(),
            'recentAudit' => AuditLog::with('actor')->latest('id')->take(10)->get(),
        ]);
    }

    public function properties(Request $request)
    {
        $status = $request->query('status');
        $query = Property::with(['owner', 'university', 'inspections'])->latest('id');
        if ($status) {
            $query->where('property_status', $status);
        }

        return view('admin.properties', ['properties' => $query->get(), 'status' => $status]);
    }

    public function decideProperty(Request $request, Property $property)
    {
        $data = $request->validate([
            'decision' => ['required', 'in:approve,reject,archive'],
            'reason' => ['nullable', 'string', 'max:255'],
        ], [], ['decision' => 'القرار']);

        $old = $property->property_status;

        if ($data['decision'] === 'approve') {
            $inspection = $property->inspections()->where('inspection_status', 'completed')->latest('completed_at')->first();
            if (! $inspection) {
                return back()->withErrors(['decision' => 'لا يمكن الاعتماد قبل تقرير معاينة مكتمل.']);
            }
            $property->update(['property_status' => 'published', 'published_at' => now(), 'verified_at' => $inspection->completed_at ?? now()]);
        } elseif ($data['decision'] === 'reject') {
            $property->update(['property_status' => 'rejected']);
        } else {
            $property->update(['property_status' => 'archived']);
        }

        AuditLog::record('property', $property->id, 'admin_'.$data['decision'], ['status' => $old], ['status' => $property->property_status]);

        \App\Models\Notification::notifyUser(
            $property->owner_id,
            'تحديث حالة الوحدة «'.$property->title.'»',
            'الحالة الجديدة: '.property_status_label($property->property_status).'.'
        );

        return back()->with('status', 'تم تحديث حالة الوحدة إلى: '.property_status_label($property->property_status));
    }

    public function assignInspector(Request $request, Property $property)
    {
        $data = $request->validate([
            'inspector_id' => ['required', 'exists:users,id'],
            'inspection_date' => ['nullable', 'date'],
        ], [], ['inspector_id' => 'المفتش']);

        $inspection = Inspection::create([
            'property_id' => $property->id,
            'inspector_id' => $data['inspector_id'],
            'inspection_status' => 'scheduled',
            'inspection_date' => $data['inspection_date'] ?? now()->addDay(),
        ]);

        AuditLog::record('inspection', $inspection->id, 'assigned', null, ['inspector_id' => $data['inspector_id']]);

        return back()->with('status', 'تم إسناد مهمة معاينة للمفتش.');
    }

    public function users()
    {
        return view('admin.users', [
            'users' => User::with('roles')->latest('id')->get(),
        ]);
    }

    public function decideUser(Request $request, User $user)
    {
        $data = $request->validate(['status' => ['required', 'in:pending,active,suspended,rejected']], [], ['status' => 'الحالة']);
        abort_if($user->id === $request->user()->id, 403, 'لا يمكنك تغيير حالة حسابك.');
        $old = $user->account_status;
        $user->update(['account_status' => $data['status']]);
        AuditLog::record('user', $user->id, 'status_changed', ['status' => $old], ['status' => $data['status']]);

        return back()->with('status', 'تم تحديث حالة الحساب.');
    }

    public function bookings()
    {
        return view('admin.bookings', [
            'bookings' => Booking::with(['property', 'renter', 'contract'])->latest('id')->get(),
        ]);
    }

    public function decideBooking(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'decision' => ['required', 'in:confirm,reject,complete'],
            'reason' => ['nullable', 'string', 'max:255'],
        ], [], ['decision' => 'القرار']);

        if ($data['decision'] === 'confirm') {
            abort_unless($booking->booking_status === 'owner_approved', 403, 'التأكيد النهائي بعد موافقة المالك فقط.');
            $booking->update(['booking_status' => 'confirmed', 'admin_decision_at' => now(), 'decided_by' => $request->user()->id]);
        } elseif ($data['decision'] === 'reject') {
            $booking->update(['booking_status' => 'rejected', 'admin_decision_at' => now(), 'decided_by' => $request->user()->id, 'rejection_reason' => $data['reason'] ?? 'رفض الإدارة']);
        } else {
            abort_unless($booking->booking_status === 'confirmed', 403, 'الإنهاء بعد التأكيد فقط.');
            $booking->update(['booking_status' => 'completed', 'admin_decision_at' => now(), 'decided_by' => $request->user()->id]);
        }

        AuditLog::record('booking', $booking->id, 'admin_'.$data['decision'], null, ['status' => $booking->booking_status]);

        \App\Models\Notification::notifyUser(
            $booking->renter_id,
            'تحديث حجزك #'.ar_num($booking->id),
            'الحالة الجديدة: '.booking_status_label($booking->booking_status).'.'
        );

        return back()->with('status', 'تم تحديث حالة الحجز إلى: '.booking_status_label($booking->booking_status));
    }

    public function contracts()
    {
        return view('admin.contracts', [
            'contracts' => Contract::with(['booking.property', 'booking.renter', 'payments'])->latest('id')->get(),
        ]);
    }

    public function audit(Request $request)
    {
        $entity = $request->query('entity');
        $query = AuditLog::with('actor')->latest('id');
        if ($entity) {
            $query->where('entity_type', $entity);
        }

        return view('admin.audit', [
            'logs' => $query->paginate(30)->withQueryString(),
            'entity' => $entity,
            'entities' => AuditLog::select('entity_type')->distinct()->orderBy('entity_type')->pluck('entity_type'),
        ]);
    }

    public function reviews()
    {
        return view('admin.reviews', [
            'reviews' => Review::with(['property', 'renter'])->latest('id')->get(),
        ]);
    }

    public function decideReview(Request $request, Review $review)
    {
        $data = $request->validate(['decision' => ['required', 'in:publish,reject']], [], ['decision' => 'القرار']);
        $review->update(['review_status' => $data['decision'] === 'publish' ? 'published' : 'rejected']);
        AuditLog::record('review', $review->id, 'admin_'.$data['decision']);

        return back()->with('status', 'تم تحديث حالة التقييم.');
    }
}
