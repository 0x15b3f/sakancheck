@extends('layouts.app')
@section('title', 'إنشاء حساب')
@section('view', 'register')
@section('content')
<div class="auth-wrap">
  <div class="auth-card auth-card-wide">
    <div class="brand" style="margin-bottom:20px"><img class="brand-logo" src="{{ asset('assets/img/logo.png') }}" alt="السكن الآمن"></div>
    <h1>أنشئ حسابك</h1>
    <p>اختر نوع الحساب وابدأ استخدام المنصة.</p>
    <form method="POST" action="{{ route('register.store') }}" id="registerForm">
      @csrf
      <div class="role-grid">
        <label class="role-option {{ old('role', 'renter') === 'renter' ? 'selected' : '' }}" data-role="renter"><input type="radio" name="role" value="renter" @checked(old('role', 'renter') === 'renter') hidden> طالب</label>
        <label class="role-option {{ old('role') === 'owner' ? 'selected' : '' }}" data-role="owner"><input type="radio" name="role" value="owner" @checked(old('role') === 'owner') hidden> مالك وحدة</label>
      </div>
      <div class="field"><label for="full_name">الاسم بالكامل</label><input id="full_name" name="full_name" value="{{ old('full_name') }}" placeholder="الاسم الأول واسم العائلة" autocomplete="name" required></div>
      <div class="field"><label for="email">البريد الإلكتروني</label><input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="name@example.com" autocomplete="username" required></div>
      <div class="field"><label for="phone">رقم الموبايل / واتساب</label><input id="phone" name="phone" type="tel" value="{{ old('phone') }}" placeholder="01012345678" autocomplete="tel" dir="ltr" required><p class="field-hint">بنستخدمه للتواصل في طلبات الحجز وتنبيهات المعاينة.</p></div>

      <div class="field-group" data-group="renter">
        <div class="field-group-title"><span>بيانات الطالب</span> بتساعدنا نرشح لك سكن قريب من جامعتك</div>
        <div class="field-grid">
          <div class="field"><label for="university">الجامعة</label><input id="university" name="university" list="universityList" value="{{ old('university') }}" placeholder="جامعة المنصورة"><datalist id="universityList">@foreach($universities as $uni)<option value="{{ $uni->name_ar }}"></option>@endforeach</datalist></div>
          <div class="field"><label for="faculty">الكلية</label><input id="faculty" name="faculty" value="{{ old('faculty') }}" placeholder="كلية الهندسة"></div>
          <div class="field"><label for="study_year">السنة الدراسية</label>
            <select id="study_year" name="study_year"><option value="">اختر السنة</option>@foreach(['السنة الأولى','السنة الثانية','السنة الثالثة','السنة الرابعة','السنة الخامسة','السنة السادسة','دراسات عليا'] as $year)<option @selected(old('study_year') === $year)>{{ $year }}</option>@endforeach</select>
          </div>
          <div class="field"><label for="preferred_city">المدينة المفضلة</label><input id="preferred_city" name="preferred_city" value="{{ old('preferred_city') }}" placeholder="المنصورة"></div>
          <div class="field"><label for="preferred_area">المنطقة المفضلة</label><input id="preferred_area" name="preferred_area" value="{{ old('preferred_area') }}" placeholder="مثال: حي الجامعة"><p class="field-hint">اختياري.</p></div>
          <div class="field"><label for="housing_type">نوع السكن المطلوب</label>
            <select id="housing_type" name="housing_type"><option value="">اختر نوع السكن</option>@foreach(['شقة كاملة','غرفة في شقة مشتركة','سرير في غرفة مشتركة','استوديو'] as $type)<option @selected(old('housing_type') === $type)>{{ $type }}</option>@endforeach</select>
          </div>
        </div>
      </div>

      <div class="field-group" data-group="owner" hidden>
        <div class="field-group-title"><span>بيانات المالك</span> بتظهر لفريق المعاينة وقت تسجيل الوحدة</div>
        <div class="field-grid">
          <div class="field"><label for="owner_area">المنطقة اللي بتسجل فيها</label><input id="owner_area" name="owner_area" value="{{ old('owner_area') }}" placeholder="مثال: حي الجامعة، المنصورة"></div>
          <div class="field"><label for="owner_units">عدد الوحدات</label><input id="owner_units" name="owner_units" type="number" min="1" max="50" value="{{ old('owner_units', 1) }}"></div>
        </div>
      </div>

      <div class="field"><label for="password">كلمة المرور</label><input id="password" name="password" type="password" placeholder="مثال: Cairo@2026" autocomplete="new-password" minlength="8" required></div>
      <div class="field"><label for="password_confirmation">تأكيد كلمة المرور</label><input id="password_confirmation" name="password_confirmation" type="password" placeholder="أعد كتابة كلمة المرور" autocomplete="new-password" required></div>
      <div class="password-rules"><strong>شروط كلمة المرور:</strong><ul><li>8 أحرف أو أكثر</li><li>حرف إنجليزي كبير واحد على الأقل (A-Z)</li><li>رمز خاص واحد على الأقل مثل @ أو # أو !</li></ul></div>
      <button class="btn btn-primary" type="submit">إنشاء الحساب</button>
    </form>
    <p class="muted" style="margin-top:14px;font-size:13px">لديك حساب بالفعل؟ <a href="{{ route('login') }}" style="color:var(--teal);font-weight:800">تسجيل الدخول</a></p>
    <div class="demo-hint">حساب الإدارة وفريق المعاينة بينشأوا من الإدارة فقط.</div>
  </div>
</div>
@endsection
@push('scripts')
<script>
(function () {
  var options = document.querySelectorAll('.role-option');
  function sync() {
    var picked = document.querySelector('input[name=role]:checked').value;
    document.querySelectorAll('[data-group]').forEach(function (g) { g.hidden = g.dataset.group !== picked; });
    options.forEach(function (o) { o.classList.toggle('selected', o.dataset.role === picked); });
  }
  options.forEach(function (o) { o.addEventListener('click', function () { o.querySelector('input').checked = true; sync(); }); });
  sync();
})();
</script>
@endpush
