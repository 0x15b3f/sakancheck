<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Favorite;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $bookings = Booking::with(['property', 'contract'])
            ->where('renter_id', $user->id)
            ->latest('id')
            ->get();

        return view('dashboard', [
            'bookings' => $bookings,
            'favorites' => Favorite::with('property')->where('user_id', $user->id)->latest('id')->get(),
            'profile' => $user->profileData(),
            'stats' => [
                'total' => $bookings->count(),
                'active' => $bookings->whereIn('booking_status', Booking::ACTIVE_STATUSES)->count(),
                'confirmed' => $bookings->where('booking_status', 'confirmed')->count(),
                'favorites' => Favorite::where('user_id', $user->id)->count(),
            ],
        ]);
    }
}
