<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title', 'لوحة الحساب') | السكن الآمن</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" type="image/png" href="{{ asset('assets/img/logo.png') }}">
<link rel="stylesheet" href="{{ asset('assets/fonts/cairo.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/base.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/refinements.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/app-extra.css') }}">
</head>
<body data-view="back">
<div id="app">
<header class="topbar">
  <a class="brand" href="{{ route('home') }}"><img class="brand-logo" src="{{ asset('assets/img/logo.png') }}" alt="السكن الآمن"></a>
  <nav class="top-links" id="topLinks">
    <a href="{{ route('home') }}">الرئيسية</a>
    <a href="{{ route('properties') }}">استكشف السكن</a>
  </nav>
  <div class="top-actions">
    <span class="who">{{ auth()->user()->full_name }} — {{ role_label(auth()->user()->roleCode()) }}</span>
    @php($unreadCount = auth()->user()->unreadNotificationsCount())
    <a class="btn btn-ghost" href="{{ route('notifications') }}">🔔 {{ $unreadCount > 0 ? ar_num($unreadCount) : 'التنبيهات' }}</a>
    <a class="btn btn-ghost" href="{{ route('profile.edit') }}">ملفي</a>
    <form method="POST" action="{{ route('logout') }}" class="inline-form">@csrf<button class="btn btn-primary" type="submit">تسجيل الخروج</button></form>
  </div>
  <button class="menu-toggle" id="menuToggle" type="button" aria-label="القائمة">☰</button>
</header>
<main id="view">
  <div class="back-shell">
    <aside class="back-side">
      <h2>@yield('panel_title', 'لوحة الحساب')</h2>
      <small>@yield('panel_sub', role_label(auth()->user()->roleCode()))</small>
      @yield('menu')
    </aside>
    <section class="back-main">
      @if(session('status'))<div class="flash-ok" role="status">{{ session('status') }}</div>@endif
      @if($errors->any())<div class="flash-error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
      @yield('content')
    </section>
  </div>
</main>
</div>
<script src="{{ asset('assets/js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
