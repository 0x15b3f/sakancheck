@extends('layouts.back')
@section('title', 'ملفي الشخصي')
@section('panel_title', 'ملفي الشخصي')
@section('menu')
  <a href="{{ auth()->user()->homeRoute() }}">▦ لوحتي</a>
  <a class="active" href="{{ route('profile.edit') }}">☺ ملفي</a>
@endsection
@section('content')
<h1>ملفي الشخصي</h1>
<div class="sub">{{ role_label(auth()->user()->roleCode()) }} — {{ auth()->user()->email }}</div>
<div class="panel">
  <form method="POST" action="{{ route('profile.update') }}" class="form-grid">
    @csrf
    <div class="field"><label for="full_name">الاسم بالكامل</label><input id="full_name" name="full_name" value="{{ old('full_name', $user->full_name) }}" required></div>
    <div class="field"><label for="phone">الموبايل / واتساب</label><input id="phone" name="phone" value="{{ old('phone', $user->phone) }}" dir="ltr" required></div>
    @if($user->hasRole('renter'))
      <div class="field"><label for="university">الجامعة</label><input id="university" name="university" value="{{ old('university', $profile['university'] ?? '') }}" list="universityList"><datalist id="universityList">@foreach($universities as $uni)<option value="{{ $uni->name_ar }}"></option>@endforeach</datalist></div>
      <div class="field"><label for="faculty">الكلية</label><input id="faculty" name="faculty" value="{{ old('faculty', $profile['faculty'] ?? '') }}"></div>
      <div class="field"><label for="study_year">السنة الدراسية</label><input id="study_year" name="study_year" value="{{ old('study_year', $profile['study_year'] ?? '') }}"></div>
      <div class="field"><label for="preferred_city">المدينة المفضلة</label><input id="preferred_city" name="preferred_city" value="{{ old('preferred_city', $profile['preferred_city'] ?? '') }}"></div>
      <div class="field"><label for="preferred_area">المنطقة المفضلة</label><input id="preferred_area" name="preferred_area" value="{{ old('preferred_area', $profile['preferred_area'] ?? '') }}"></div>
      <div class="field"><label for="housing_type">نوع السكن المطلوب</label><input id="housing_type" name="housing_type" value="{{ old('housing_type', $profile['housing_type'] ?? '') }}"></div>
    @endif
    @if($user->hasRole('owner'))
      <div class="field"><label for="owner_area">منطقة التسجيل</label><input id="owner_area" name="owner_area" value="{{ old('owner_area', $profile['owner_area'] ?? '') }}"></div>
      <div class="field"><label for="owner_units">عدد الوحدات</label><input id="owner_units" name="owner_units" type="number" min="1" max="50" value="{{ old('owner_units', $profile['owner_units'] ?? 1) }}"></div>
    @endif
    <div class="full"><button class="btn btn-primary" type="submit">حفظ البيانات</button></div>
  </form>
</div>
@endsection
