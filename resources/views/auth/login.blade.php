@extends('layouts.app')
@section('title', 'تسجيل الدخول')
@section('view', 'login')
@section('content')
<div class="auth-wrap">
  <div class="auth-card">
    <div class="brand" style="margin-bottom:20px"><img class="brand-logo" src="{{ asset('assets/img/logo.png') }}" alt="السكن الآمن"></div>
    <h1>أهلًا بعودتك</h1>
    <p>سجل الدخول إلى حسابك لمتابعة استخدام المنصة.</p>
    <form method="POST" action="{{ route('login.store') }}">
      @csrf
      <div class="field"><label for="email">البريد الإلكتروني</label><input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="name@example.com" autocomplete="username" required autofocus></div>
      <div class="field"><label for="password">كلمة المرور</label><input id="password" name="password" type="password" placeholder="••••••••" autocomplete="current-password" required></div>
      <div class="link-row"><a href="{{ route('password.request') }}">نسيت كلمة المرور؟</a></div>
      <button class="btn btn-primary" type="submit">دخول إلى المنصة</button>
    </form>
    <p class="muted" style="margin-top:10px;font-size:13px">ليس لديك حساب؟ <a href="{{ route('register') }}" style="color:var(--teal);font-weight:800">إنشاء حساب جديد</a></p>
  </div>
</div>
@endsection
