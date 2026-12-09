<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\University;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'city' => ['nullable', 'string', 'max:100'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'audience' => ['nullable', 'in:students,female_students'],
            'university' => ['nullable', 'integer'],
        ]);

        $query = Property::published()->with(['university', 'reviews']);

        if (! empty($filters['city'])) {
            $city = $filters['city'];
            $query->where(fn ($q) => $q->where('governorate', 'like', "%{$city}%")->orWhere('area', 'like', "%{$city}%"));
        }
        if (! empty($filters['budget'])) {
            $query->where('monthly_rent', '<=', $filters['budget']);
        }
        if (! empty($filters['audience'])) {
            $query->whereIn('audience', [$filters['audience'], 'all']);
        }
        if (! empty($filters['university'])) {
            $query->where('university_id', $filters['university']);
        }

        return view('properties.index', [
            'properties' => $query->orderBy('monthly_rent')->get(),
            'filters' => $filters,
            'universities' => University::orderBy('name_ar')->get(),
            'cities' => Property::published()->select('governorate')->distinct()->orderBy('governorate')->pluck('governorate'),
        ]);
    }

    public function show(Property $property)
    {
        $user = auth()->user();
        $canPreview = $property->isPublished()
            || ($user && ($user->hasRole('admin') || $user->id === $property->owner_id));

        abort_unless($canPreview, 404);

        $property->load(['university', 'owner', 'reviews.renter', 'inspections']);

        $canBook = $user && $user->hasRole('renter')
            && $property->isPublished()
            && ! $property->bookings()->where('renter_id', $user->id)->whereIn('booking_status', \App\Models\Booking::ACTIVE_STATUSES)->exists();

        return view('properties.show', [
            'property' => $property,
            'inspection' => $property->inspections->where('inspection_status', 'completed')->sortByDesc('completed_at')->first(),
            'reviews' => $property->reviews->where('review_status', 'published'),
            'rating' => $property->averageRating(),
            'canBook' => $canBook,
            'isFavorite' => $user ? $property->favorites()->where('user_id', $user->id)->exists() : false,
        ]);
    }
}
