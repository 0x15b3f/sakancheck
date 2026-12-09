<?php

namespace App\Http\Controllers;

use App\Models\University;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user();

        return view('profile', [
            'user' => $user,
            'profile' => $user->profileData(),
            'universities' => University::orderBy('name_ar')->get(),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'full_name' => ['required', 'string', 'min:5', 'max:180'],
            'phone' => ['required', 'string', 'max:25'],
            'university' => ['nullable', 'string', 'max:160'],
            'faculty' => ['nullable', 'string', 'max:160'],
            'study_year' => ['nullable', 'string', 'max:40'],
            'preferred_city' => ['nullable', 'string', 'max:100'],
            'preferred_area' => ['nullable', 'string', 'max:120'],
            'housing_type' => ['nullable', 'string', 'max:60'],
            'owner_area' => ['nullable', 'string', 'max:120'],
            'owner_units' => ['nullable', 'integer', 'min:1', 'max:50'],
        ], [], ['full_name' => 'الاسم بالكامل', 'phone' => 'رقم الموبايل']);

        $user->update(['full_name' => $data['full_name'], 'phone' => $data['phone']]);

        $profile = $user->profile ?: $user->profile()->create(['project_id' => \App\Models\Project::SAKAN, 'profile_data' => []]);
        $profile->update(['profile_data' => array_filter(
            collect($data)->except(['full_name', 'phone'])->all(),
            fn ($v) => $v !== null && $v !== ''
        )]);

        return back()->with('status', 'تم تحديث بيانات الحساب.');
    }

    public function password(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'regex:/[A-Z]/', 'regex:/[^A-Za-z0-9]/', 'confirmed'],
        ], [
            'password.regex' => 'كلمة المرور تحتاج حرفًا إنجليزيًا كبيرًا ورمزًا خاصًا واحدًا على الأقل.',
            'password.confirmed' => 'تأكيد كلمة المرور غير مطابق.',
        ], ['current_password' => 'كلمة المرور الحالية', 'password' => 'كلمة المرور الجديدة']);

        if (! \Illuminate\Support\Facades\Hash::check($data['current_password'], $request->user()->password_hash)) {
            return back()->withErrors(['current_password' => 'كلمة المرور الحالية غير صحيحة.']);
        }

        $request->user()->forceFill(['password_hash' => \Illuminate\Support\Facades\Hash::make($data['password'])])->save();
        \App\Models\AuditLog::record('user', $request->user()->id, 'password_changed');

        return back()->with('status', 'تم تغيير كلمة المرور.');
    }
}
