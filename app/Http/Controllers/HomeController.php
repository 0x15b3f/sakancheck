<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Property;
use App\Models\University;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        $properties = Property::published()->with('university')->latest('published_at')->take(3)->get();
        $stats = [
            'properties' => Property::published()->count(),
            'inspections' => \App\Models\Inspection::where('inspection_status', 'completed')->count(),
            'owners' => User::whereHas('roles', fn ($q) => $q->where('role_code', 'owner'))->count(),
            'bookings' => Booking::where('booking_status', 'confirmed')->count(),
        ];

        return view('home', [
            'properties' => $properties,
            'stats' => $stats,
            'universities' => University::orderBy('name_ar')->get(),
            'cities' => Property::published()->select('governorate')->distinct()->orderBy('governorate')->pluck('governorate'),
        ]);
    }

    public function how()
    {
        return view('how');
    }
}
