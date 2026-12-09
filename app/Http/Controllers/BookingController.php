<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Property;
use App\Services\BookingService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request, Property $property, BookingService $service)
    {
        $data = $request->validate([
            'booking_start' => ['required', 'date'],
            'booking_end' => ['required', 'date'],
            'occupants' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [], [
            'booking_start' => 'تاريخ البداية',
            'booking_end' => 'تاريخ النهاية',
            'occupants' => 'عدد المقيمين',
        ]);

        $booking = $service->create($property, $request->user(), $data);

        return redirect()->route('dashboard')->with('status', 'تم إرسال طلب الحجز رقم '.ar_num($booking->id).' إلى المالك.');
    }

    public function cancel(Request $request, Booking $booking)
    {
        $user = $request->user();
        abort_unless($user->id === $booking->renter_id || $user->hasRole('admin'), 403);

        abort_unless(in_array($booking->booking_status, ['requested', 'owner_approved'], true), 403, 'لا يمكن إلغاء هذا الحجز في حالته الحالية.');

        $booking->update(['booking_status' => 'cancelled', 'decided_by' => $user->id, 'rejection_reason' => 'ألغي بواسطة '.role_label($user->roleCode())]);
        \App\Models\AuditLog::record('booking', $booking->id, 'cancelled', null, ['status' => 'cancelled']);

        return back()->with('status', 'تم إلغاء طلب الحجز.');
    }
}
