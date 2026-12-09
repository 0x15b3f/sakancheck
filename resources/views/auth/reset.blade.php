@extends('layouts.app')
@section('title', 'تعيين كلمة مرور جديدة')
@section('view', 'reset')
@section('content')
<div class="auth-wrap">
  <div class="auth-card">
    <div class="brand" style="margin-bottom:20px"><img class="brand-logo" src="{{ asset('assets/img/logo.png') }}" alt="السكن الآمن"></div>
    <h1>تعيين كلمة مرور جديدة</h1>
    <p>اختر كلمة مرور جديدة لحسابك.</p>
    <form method="POST" action="{{ route('password.update') }}">
      @csrf
      <input type="hidden" name="token" value="{{ $token }}">
      <div class="field"><label for="email">البريد الإلكتروني</label><input id="email" name="email" type="email" value="{{ old('email', $email) }}" required></div>
      <div class="field"><label for="password">كلمة المرور الجديدة</label><input id="password" name="password" type="password" minlength="8" required></div>
      <div class="field"><label for="password_confirmation">تأكيد كلمة المرور</label><input id="password_confirmation" name="password_confirmation" type="password" required></div>
      <div class="password-rules"><strong>شروط كلمة المرور:</strong><ul><li>8 أحرف أو أكثر</li><li>حرف إنجليزي كبير واحد على الأقل (A-Z)</li><li>رمز خاص واحد على الأقل مثل @ أو # أو !</li></ul></div>
      <button class="btn btn-primary" type="submit">حفظ كلمة المرور</button>
    </form>
    <p class="muted" style="margin-top:12px;font-size:13px"><a href="{{ route('login') }}" style="color:var(--teal);font-weight:800">العودة إلى تسجيل الدخول</a></p>
  </div>
</div>
@endsection
