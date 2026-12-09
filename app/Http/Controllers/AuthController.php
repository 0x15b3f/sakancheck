<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectMembership;
use App\Models\ProjectProfile;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [], ['email' => 'البريد الإلكتروني', 'password' => 'كلمة المرور']);

        $user = User::where('email', mb_strtolower(trim($data['email'])))->first();

        if (! $user || ! Hash::check($data['password'], $user->password_hash)) {
            return back()->withInput($request->only('email'))->withErrors(['email' => 'بيانات الدخول غير صحيحة.']);
        }

        if ($user->account_status !== 'active') {
            return back()->withInput($request->only('email'))->withErrors([
                'email' => 'حسابك '.account_status_word($user->account_status).' — تواصل مع إدارة المنصة.',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->save();

        return redirect()->intended($user->homeRoute());
    }

    public function showRegister()
    {
        return view('auth.register', ['universities' => \App\Models\University::orderBy('name_ar')->get()]);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(['renter', 'owner'])],
            'full_name' => ['required', 'string', 'min:5', 'max:180'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:25'],
            'password' => ['required', 'string', 'min:8', 'regex:/[A-Z]/', 'regex:/[^A-Za-z0-9]/', 'confirmed'],
        ], [
            'password.regex' => 'كلمة المرور تحتاج حرفًا إنجليزيًا كبيرًا ورمزًا خاصًا واحدًا على الأقل.',
            'password.confirmed' => 'تأكيد كلمة المرور غير مطابق.',
            'full_name.min' => 'اكتب الاسم الأول واسم العائلة على الأقل.',
        ], [
            'full_name' => 'الاسم بالكامل',
            'email' => 'البريد الإلكتروني',
            'phone' => 'رقم الموبايل',
            'password' => 'كلمة المرور',
            'role' => 'نوع الحساب',
        ]);

        $phone = $this->normalizePhone($data['phone']);
        if (! $phone) {
            return back()->withInput()->withErrors(['phone' => 'رقم الموبايل غير صحيح. اكتب رقمًا مصريًا مثل 01012345678.']);
        }

        $profile = $request->validate([
            'university' => ['nullable', 'string', 'max:160'],
            'faculty' => ['nullable', 'string', 'max:160'],
            'study_year' => ['nullable', 'string', 'max:40'],
            'preferred_city' => ['nullable', 'string', 'max:100'],
            'preferred_area' => ['nullable', 'string', 'max:120'],
            'housing_type' => ['nullable', 'string', 'max:60'],
            'owner_area' => ['nullable', 'string', 'max:120'],
            'owner_units' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        if ($data['role'] === 'renter') {
            $request->validate([
                'university' => ['required', 'string', 'min:3', 'max:160'],
                'faculty' => ['required', 'string', 'min:3', 'max:160'],
                'study_year' => ['required', 'string', 'max:40'],
                'preferred_city' => ['required', 'string', 'max:100'],
                'housing_type' => ['required', 'string', 'max:60'],
            ], [], ['university' => 'الجامعة', 'faculty' => 'الكلية', 'study_year' => 'السنة الدراسية', 'preferred_city' => 'المدينة المفضلة', 'housing_type' => 'نوع السكن المطلوب']);
        } else {
            $request->validate([
                'owner_area' => ['required', 'string', 'min:3', 'max:120'],
                'owner_units' => ['required', 'integer', 'min:1', 'max:50'],
            ], [], ['owner_area' => 'منطقة التسجيل', 'owner_units' => 'عدد الوحدات']);
        }

        $user = DB::transaction(function () use ($data, $phone, $profile) {
            $user = User::create([
                'full_name' => trim($data['full_name']),
                'email' => mb_strtolower(trim($data['email'])),
                'phone' => $phone,
                'password_hash' => Hash::make($data['password']),
                'account_status' => 'active',
                'email_verified_at' => now(),
            ]);

            $role = Role::where('project_id', Project::SAKAN)->where('role_code', $data['role'])->firstOrFail();
            $user->roles()->attach($role->id);

            ProjectMembership::create([
                'project_id' => Project::SAKAN,
                'user_id' => $user->id,
                'membership_status' => 'active',
                'approved_at' => now(),
            ]);

            ProjectProfile::create([
                'project_id' => Project::SAKAN,
                'user_id' => $user->id,
                'profile_data' => array_filter($profile, fn ($v) => $v !== null && $v !== ''),
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route($user->homeRoute() === route('dashboard') ? 'dashboard' : ($user->roleCode() === 'owner' ? 'owner.dashboard' : 'dashboard'))
            ->with('status', 'تم إنشاء الحساب وتسجيل الدخول بنجاح.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', 'تم تسجيل الخروج.');
    }

    public function showForgot()
    {
        return view('auth.forgot');
    }

    public function sendReset(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email']], [], ['email' => 'البريد الإلكتروني']);
        $user = User::where('email', mb_strtolower(trim($data['email'])))->first();

        if (! $user) {
            return back()->withInput()->withErrors(['email' => 'هذا البريد غير مسجل على المنصة.']);
        }

        $token = \Illuminate\Support\Str::random(48);
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            ['token' => Hash::make($token), 'created_at' => now()]
        );

        // لا يوجد بريد صادر في النسخة المحلية: الرابط يظهر على الشاشة بدل إرساله.
        return back()->with('reset_link', route('password.reset', ['token' => $token, 'email' => $user->email]));
    }

    public function showReset(Request $request, string $token)
    {
        return view('auth.reset', ['token' => $token, 'email' => $request->query('email', '')]);
    }

    public function reset(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'token' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'regex:/[A-Z]/', 'regex:/[^A-Za-z0-9]/', 'confirmed'],
        ], [
            'password.regex' => 'كلمة المرور تحتاج حرفًا إنجليزيًا كبيرًا ورمزًا خاصًا واحدًا على الأقل.',
        ], ['email' => 'البريد الإلكتروني', 'password' => 'كلمة المرور']);

        $row = DB::table('password_reset_tokens')->where('email', mb_strtolower(trim($data['email'])))->first();

        if (! $row || ! Hash::check($data['token'], $row->token)) {
            return back()->withInput($request->only('email'))->withErrors(['email' => 'رابط إعادة التعيين غير صالح أو مستخدم من قبل.']);
        }
        if (now()->diffInMinutes($row->created_at) > 60) {
            return back()->withInput($request->only('email'))->withErrors(['email' => 'انتهت صلاحية رابط إعادة التعيين. اطلب رابطًا جديدًا.']);
        }

        $user = User::where('email', $row->email)->firstOrFail();
        $user->forceFill(['password_hash' => Hash::make($data['password'])])->save();
        DB::table('password_reset_tokens')->where('email', $row->email)->delete();

        return redirect()->route('login')->with('status', 'تم تعيين كلمة المرور الجديدة. سجل الدخول بها.');
    }

    private function normalizePhone(?string $value): ?string
    {
        $digits = preg_replace('/[^\d+]/', '', (string) $value);
        $digits = preg_replace('/^\+/', '', $digits);
        if (str_starts_with($digits, '0020')) {
            $digits = substr($digits, 2);
        }
        if (str_starts_with($digits, '20')) {
            $digits = substr($digits, 2);
        }
        if (str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }

        return preg_match('/^1[0125]\d{8}$/', $digits) ? '+20'.$digits : null;
    }
}
