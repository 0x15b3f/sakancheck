<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Property;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingService
{
    /**
     * إنشاء طلب حجز داخل معاملة مع قفل على الوحدة،
     * حتى لا يقبل النظام طلبين متداخلين في نفس الفترة.
     */
    public function create(Property $property, User $renter, array $data): Booking
    {
        $start = Carbon::parse($data['booking_start'])->startOfDay();
        $end = Carbon::parse($data['booking_end'])->startOfDay();
        $occupants = (int) ($data['occupants'] ?? 1);

        if ($end->lessThanOrEqualTo($start)) {
            throw ValidationException::withMessages(['booking_end' => 'تاريخ النهاية يجب أن يكون بعد تاريخ البداية.']);
        }
        if ($start->isBefore(Carbon::today())) {
            throw ValidationException::withMessages(['booking_start' => 'لا يمكن الحجز بتاريخ بداية في الماضي.']);
        }
        if ($occupants < 1 || $occupants > $property->capacity) {
            throw ValidationException::withMessages(['occupants' => 'عدد المقيمين يجب أن يكون من ١ إلى '.ar_num($property->capacity).'.']);
        }
        if (! $property->isPublished()) {
            throw ValidationException::withMessages(['property' => 'الوحدة غير معتمدة للحجز حاليًا.']);
        }

        return DB::transaction(function () use ($property, $renter, $start, $end, $occupants, $data) {
            $locked = Property::whereKey($property->id)->lockForUpdate()->first();

            if (! $locked || ! $locked->isPublished()) {
                throw ValidationException::withMessages(['property' => 'الوحدة غير متاحة للحجز حاليًا.']);
            }

            $conflict = Booking::where('property_id', $locked->id)
                ->whereIn('booking_status', Booking::ACTIVE_STATUSES)
                ->where('booking_start', '<', $end->copy()->addDay())
                ->where('booking_end', '>=', $start)
                ->exists();

            if ($conflict) {
                throw ValidationException::withMessages(['booking_start' => 'يوجد طلب أو حجز نشط متداخل مع نفس الفترة.']);
            }

            $booking = Booking::create([
                'property_id' => $locked->id,
                'renter_id' => $renter->id,
                'booking_start' => $start,
                'booking_end' => $end,
                'booking_status' => 'requested',
                'notes' => $data['notes'] ?? null,
                'occupants' => $occupants,
            ]);

            \App\Models\Notification::notifyUser(
                $locked->owner_id,
                'طلب حجز جديد على «'.$locked->title.'»',
                'أرسل '.$renter->full_name.' طلب حجز من '.$start->toDateString().' إلى '.$end->toDateString().'.'
            );

            return $booking;
        });
    }
}
