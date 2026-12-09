<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Booking $booking)
    {
        $user = $request->user();
        abort_unless($user->id === $booking->renter_id, 403);
        abort_unless(in_array($booking->booking_status, ['confirmed', 'completed'], true), 403, 'التقييم متاح بعد تأكيد الحجز فقط.');

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:600'],
        ], [], ['rating' => 'التقييم', 'comment' => 'التعليق']);

        Review::updateOrCreate(
            ['property_id' => $booking->property_id, 'renter_id' => $user->id],
            ['booking_id' => $booking->id, 'rating' => $data['rating'], 'comment' => $data['comment'] ?? null, 'review_status' => 'pending']
        );

        return back()->with('status', 'تم إرسال تقييمك للمراجعة قبل نشره.');
    }
}
