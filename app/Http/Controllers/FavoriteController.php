<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Property;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function toggle(Request $request, Property $property)
    {
        $user = $request->user();
        $existing = Favorite::where('property_id', $property->id)->where('user_id', $user->id)->first();

        if ($existing) {
            $existing->delete();

            return back()->with('status', 'تم حذف الوحدة من المفضلة.');
        }

        Favorite::create(['property_id' => $property->id, 'user_id' => $user->id]);

        return back()->with('status', 'تمت إضافة الوحدة إلى المفضلة.');
    }
}
