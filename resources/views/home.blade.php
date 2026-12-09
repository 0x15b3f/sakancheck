@extends('layouts.app')
@section('title', 'السكن الآمن')
@section('view', 'home')
@section('content')
<div class="auth-wrap">
  <div class="auth-card" style="max-width:620px">
    <div class="brand" style="margin-bottom:20px"><img class="brand-logo" src="{{ asset('assets/img/logo.png') }}" alt="السكن الآمن"></div>
    <h1>السكن الآمن</h1>
    <p>نسخة الحسابات: إنشاء حساب، تسجيل دخول وخروج، واستعادة كلمة المرور برابط حقيقي.</p>

    @auth
      <div class="demo-hint" style="margin-top:16px;background:#e9faf6;color:#0f3d3e;font-size:13px;line-height:1.9">
        <b>{{ auth()->user()->full_name }}</b>
        <br>{{ auth()->user()->email }} — {{ role_label(auth()->user()->roleCode()) }}
      </div>
      <form method="POST" action="{{ route('logout') }}" style="margin-top:16px">
        @csrf
        <button class="btn btn-primary" type="submit">تسجيل الخروج</button>
      </form>
    @else
      <div class="row-actions" style="margin-top:18px">
        <a class="btn btn-primary" href="{{ route('login') }}">تسجيل الدخول</a>
        <a class="btn btn-outline" href="{{ route('register') }}">إنشاء حساب جديد</a>
      </div>
      <p class="muted" style="margin-top:14px;font-size:13px">نسيت كلمة المرور؟ <a href="{{ route('password.request') }}" style="color:var(--teal);font-weight:800">استعدها من هنا</a></p>
    @endauth
  </div>
</div>
@endsection
