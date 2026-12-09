<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Booking;
use App\Models\Contract;
use App\Models\Inspection;
use App\Models\Property;
use App\Models\University;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OwnerController extends Controller
{
    public function dashboard()
    {
        $owner = auth()->user();
        $properties = Property::with(['university', 'inspections'])->where('owner_id', $owner->id)->latest('id')->get();
        $bookings = Booking::with(['property', 'renter', 'contract'])
            ->whereHas('property', fn ($q) => $q->where('owner_id', $owner->id))
            ->latest('id')->get();

        return view('owner.dashboard', [
            'properties' => $properties,
            'bookings' => $bookings,
            'stats' => [
                'properties' => $properties->count(),
                'published' => $properties->where('property_status', 'published')->count(),
                'requests' => $bookings->where('booking_status', 'requested')->count(),
                'confirmed' => $bookings->where('booking_status', 'confirmed')->count(),
            ],
        ]);
    }

    public function create()
    {
        return view('owner.form', ['property' => new Property(['property_type' => 'apartment', 'audience' => 'students', 'capacity' => 1]), 'universities' => University::orderBy('name_ar')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['owner_id'] = $request->user()->id;
        $data['property_status'] = 'pending_review';

        $property = Property::create($data);
        AuditLog::record('property', $property->id, 'created', null, ['status' => 'pending_review']);

        return redirect()->route('owner.dashboard')->with('status', 'تم تسجيل الوحدة وإرسالها لمراجعة الإدارة والمعاينة.');
    }

    public function edit(Property $property)
    {
        $this->authorizeOwner($property);

        return view('owner.form', ['property' => $property, 'universities' => University::orderBy('name_ar')->get()]);
    }

    public function update(Request $request, Property $property)
    {
        $this->authorizeOwner($property);
        $data = $this->validated($request);
        $old = $property->only(['title', 'monthly_rent', 'capacity', 'property_status']);
        $property->update($data);
        AuditLog::record('property', $property->id, 'updated', $old, $property->only(['title', 'monthly_rent', 'capacity', 'property_status']));

        return redirect()->route('owner.dashboard')->with('status', 'تم تحديث بيانات الوحدة.');
    }

    public function bookingDecision(Request $request, Booking $booking)
    {
        $user = $request->user();
        abort_unless($booking->property->owner_id === $user->id, 403);
        abort_unless($booking->booking_status === 'requested', 403, 'لا يمكن اتخاذ قرار في هذه الحالة.');

        $data = $request->validate([
            'decision' => ['required', 'in:approve,reject'],
            'reason' => ['nullable', 'string', 'max:255'],
        ], [], ['decision' => 'القرار', 'reason' => 'السبب']);

        if ($data['decision'] === 'approve') {
            $booking->update(['booking_status' => 'owner_approved', 'owner_decision_at' => now(), 'decided_by' => $user->id]);
            \App\Models\Notification::notifyUser(
                $booking->renter_id,
                'موافقة المالك على طلب الحجز #'.ar_num($booking->id),
                'طلبك على «'.$booking->property->title.'» بانتظار اعتماد الإدارة.'
            );
            $message = 'تمت الموافقة على الطلب، وهو الآن بانتظار اعتماد الإدارة.';
        } else {
            $booking->update([
                'booking_status' => 'rejected',
                'owner_decision_at' => now(),
                'decided_by' => $user->id,
                'rejection_reason' => $data['reason'] ?? 'رفض المالك',
            ]);
            \App\Models\Notification::notifyUser(
                $booking->renter_id,
                'رفض المالك طلب الحجز #'.ar_num($booking->id),
                'السبب: '.($data['reason'] ?? 'رفض المالك')
            );
            $message = 'تم رفض الطلب.';
        }

        AuditLog::record('booking', $booking->id, 'owner_'.$data['decision'], null, ['status' => $booking->booking_status]);

        return back()->with('status', $message);
    }

    public function storeContract(Request $request, Booking $booking)
    {
        $user = $request->user();
        abort_unless($booking->property->owner_id === $user->id, 403);
        abort_unless($booking->booking_status === 'confirmed', 403, 'العقد يُنشأ بعد تأكيد الحجز فقط.');
        abort_if($booking->contract()->exists(), 403, 'لهذا الحجز عقد بالفعل.');

        $data = $request->validate([
            'deposit' => ['required', 'numeric', 'min:0'],
            'terms' => ['nullable', 'string', 'max:1000'],
        ], [], ['deposit' => 'مبلغ التأمين']);

        $contract = Contract::create([
            'booking_id' => $booking->id,
            'contract_number' => 'SC-'.now()->format('Y').'-'.str_pad((string) $booking->id, 5, '0', STR_PAD_LEFT),
            'monthly_rent' => $booking->property->monthly_rent,
            'deposit' => $data['deposit'],
            'start_date' => $booking->booking_start->toDateString(),
            'end_date' => $booking->booking_end->toDateString(),
            'contract_status' => 'pending_signature',
            'terms' => $data['terms'] ?? 'يلتزم الطرفان بشروط الحجز المعتمدة من إدارة المنصة.',
        ]);
        AuditLog::record('contract', $contract->id, 'created', null, ['number' => $contract->contract_number]);

        \App\Models\Notification::notifyUser(
            $booking->renter_id,
            'عقد جديد بانتظار توقيعك',
            'أنشأ المالك العقد '.$contract->contract_number.' لحجز «'.$booking->property->title.'».'
        );

        return back()->with('status', 'تم إنشاء العقد '.$contract->contract_number.' وبانتظار توقيع الطرفين.');
    }

    private function authorizeOwner(Property $property): void
    {
        abort_unless($property->owner_id === auth()->id(), 403, 'هذه الوحدة ليست على حسابك.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'min:6', 'max:180'],
            'property_type' => ['required', 'in:apartment,room,studio,other'],
            'governorate' => ['required', 'string', 'max:100'],
            'area' => ['required', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:400'],
            'monthly_rent' => ['required', 'numeric', 'min:200', 'max:100000'],
            'bedrooms' => ['required', 'integer', 'min:1', 'max:20'],
            'bathrooms' => ['nullable', 'integer', 'min:1', 'max:10'],
            'capacity' => ['required', 'integer', 'min:1', 'max:20'],
            'audience' => ['required', 'in:students,female_students,all'],
            'university_id' => ['nullable', 'exists:sakan_universities,id'],
            'services' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1200'],
        ], [
            'title.min' => 'اكتب عنوانًا واضحًا للوحدة (٦ أحرف على الأقل).',
            'monthly_rent.min' => 'الإيجار الشهري غير منطقي.',
        ], [
            'title' => 'عنوان الوحدة', 'property_type' => 'نوع الوحدة', 'governorate' => 'المحافظة',
            'area' => 'المنطقة', 'monthly_rent' => 'الإيجار الشهري', 'bedrooms' => 'عدد الغرف',
            'bathrooms' => 'عدد الحمامات', 'capacity' => 'السعة', 'audience' => 'الفئة',
        ]);
    }
}
