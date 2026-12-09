<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title', 'الرئيسية') | السكن الآمن</title>
<meta name="description" content="السكن الآمن — منصة السكن الطلابي الموثوق: وحدات تمت معاينتها ميدانيًا، وحجز بخطوات واضحة.">
<meta name="theme-color" content="#0f3d3e">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" type="image/png" href="{{ asset('assets/img/logo.png') }}">
<link rel="preload" href="{{ asset('assets/fonts/cairo-SLXVc1nY6HkvangtZmpQdkhzfH5lkSscQyyS4J0.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="{{ asset('assets/fonts/cairo.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/base.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/refinements.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/app-extra.css') }}">
</head>
<body data-view="@yield('view', 'page')">
<div id="app">
<header class="topbar">
  <a class="brand" href="{{ route('home') }}"><img class="brand-logo" src="{{ asset('assets/img/logo.png') }}" alt="السكن الآمن"></a>
  <nav class="top-links" id="topLinks">
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">الرئيسية</a>
    <a href="{{ route('properties') }}" class="{{ request()->routeIs('properties*') ? 'active' : '' }}">استكشف السكن</a>
    <a href="{{ route('how') }}" class="{{ request()->routeIs('how') ? 'active' : '' }}">كيف نعمل؟</a>
  </nav>
  <div class="top-actions" id="topActions">
    @auth
      @php($unreadCount = auth()->user()->unreadNotificationsCount())
      <a class="btn btn-ghost" href="{{ route('notifications') }}">🔔 {{ $unreadCount > 0 ? ar_num($unreadCount) : 'التنبيهات' }}</a>
      <a class="btn btn-ghost" href="{{ auth()->user()->homeRoute() }}">حسابي</a>
      <span class="who">{{ auth()->user()->full_name }}</span>
      <form method="POST" action="{{ route('logout') }}" class="inline-form">@csrf<button class="btn btn-primary" type="submit">تسجيل الخروج</button></form>
    @else
      <a class="btn btn-primary" href="{{ route('login') }}">تسجيل الدخول</a>
      <a class="btn btn-outline" href="{{ route('register') }}">إنشاء حساب</a>
    @endauth
  </div>
  <button class="menu-toggle" id="menuToggle" type="button" aria-label="القائمة">☰</button>
</header>
<main id="view">
  @if(session('status'))
    <div class="container"><div class="flash-ok" role="status">{{ session('status') }}</div></div>
  @endif
  @if($errors->any())
    <div class="container"><div class="flash-error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div></div>
  @endif
  @yield('content')
</main>
<footer class="footer">
  <div class="brand"><img class="brand-logo" src="{{ asset('assets/img/logo.png') }}" alt="السكن الآمن"></div>
  <p>اختيار سكنك يبدأ بالثقة.</p>
  <div class="footer-end">
    <button class="footer-support" type="button" id="supportToggle">الدعم عبر واتساب</button>
    <small>© السكن الآمن — {{ ar_num(now()->year) }}</small>
  </div>
</footer>
</div>
<div class="support-widget" id="supportWidget">
  <div class="support-panel" id="supportPanel" hidden>
    <div class="support-head">
      <b>الدعم عبر واتساب</b>
      <button class="support-close" type="button" id="supportClose" aria-label="إغلاق">✕</button>
    </div>
    <p class="support-line">تحدث مع فريق السكن الآمن مباشرة على واتساب لأي سؤال عن الوحدات أو الحجز أو المعاينة.</p>
    @if($support = config('sakan.support_whatsapp'))
      <div class="support-number">+{{ $support }}</div>
      <div class="support-hours">يوميًا من ٩ صباحًا إلى ٩ مساءً</div>
      <a class="btn btn-teal support-start" href="https://wa.me/{{ $support }}" target="_blank" rel="noopener">ابدأ محادثة واتساب</a>
    @else
      <p class="support-note">سيتم إتاحة الدعم على واتساب بعد إضافة رقم الفريق في إعدادات المنصة.</p>
    @endif
  </div>
  <button class="support-fab" type="button" id="supportFab" aria-expanded="false" aria-controls="supportPanel" aria-label="الدعم عبر واتساب"><span class="support-fab-text">الدعم</span></button>
</div>
<script src="{{ asset('assets/js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
