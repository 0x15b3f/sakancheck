@extends('layouts.app')
@section('title', 'استعادة كلمة المرور')
@section('view', 'forgot')
@section('content')
<div class="auth-wrap">
  <div class="auth-card">
    <div class="brand" style="margin-bottom:20px"><img class="brand-logo" src="{{ asset('assets/img/logo.png') }}" alt="السكن الآمن"></div>
    <h1>استعادة كلمة المرور</h1>
    <p>اكتب البريد الإلكتروني أو رقم الموبايل المسجل على حسابك.</p>
    <form method="POST" action="{{ route('password.email') }}">
      @csrf
      <div class="field"><label for="email">البريد الإلكتروني</label><input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="name@example.com" required></div>
      <button class="btn btn-primary" type="submit">إرسال رابط الاستعادة</button>
    </form>
    @if(session('reset_link'))
      <div class="alert success" style="margin-top:14px">
        رابط إعادة تعيين كلمة المرور جاهز:
        <br><a href="{{ session('reset_link') }}" style="color:var(--teal);font-weight:800;direction:ltr;display:inline-block">{{ session('reset_link') }}</a>
        <br><small>صلاحية الرابط ٦٠ دقيقة. في هذه النسخة المحلية لا يوجد بريد صادر، لذلك يظهر الرابط هنا.</small>
      </div>
    @endif
    <p class="muted" style="margin-top:12px;font-size:13px"><a href="{{ route('login') }}" style="color:var(--teal);font-weight:800">العودة إلى تسجيل الدخول</a></p>
  </div>
</div>
@endsection
