@extends('layouts.app')
@section('title', 'استعادة كلمة المرور')
@section('view', 'forgot')
@section('content')
<div class="auth-wrap">
  <div class="auth-card">
    <div class="brand" style="margin-bottom:20px"><img class="brand-logo" src="{{ asset('assets/img/logo.png') }}" alt="السكن الآمن"></div>
    <h1>استعادة كلمة المرور</h1>
    <p>اكتب البريد الإلكتروني المسجل على حسابك، وسنرسل لك رابط تعيين كلمة مرور جديدة.</p>
    <form method="POST" action="{{ route('password.email') }}">
      @csrf
      <div class="field"><label for="email">البريد الإلكتروني</label><input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="name@example.com" required></div>
      <button class="btn btn-primary" type="submit">إرسال رابط الاستعادة</button>
    </form>
    @if(session('dev_link'))
      <div class="demo-hint" style="margin-top:14px;background:#e9faf6;color:#0f3d3e;font-size:11px;line-height:1.9">
        رابط إعادة تعيين كلمة المرور (يظهر محليًا فقط، ولا يظهر في الإنتاج):
        <a href="{{ session('dev_link') }}" style="color:#0a9584;font-weight:800;display:block;margin-top:6px;direction:ltr;text-align:left;word-break:break-all">{{ session('dev_link') }}</a>
        <span style="color:#718096;font-size:10px">صلاحية الرابط ٦٠ دقيقة، ويعمل مرة واحدة فقط.</span>
      </div>
    @endif
    <p class="muted" style="margin-top:12px;font-size:13px"><a href="{{ route('login') }}" style="color:var(--teal);font-weight:800">العودة إلى تسجيل الدخول</a></p>
  </div>
</div>
@endsection
