@extends('layouts.back')
@section('title', 'مهمة معاينة')
@section('panel_title', 'فريق المعاينة')
@section('menu')
  <a href="{{ route('inspector.dashboard') }}">⌕ مهام المعاينة</a>
@endsection
@section('content')
<h1>{{ $inspection->property->title }}</h1>
<div class="sub">{{ $inspection->property->area }}، {{ $inspection->property->governorate }} — المالك: {{ $inspection->property->owner->full_name }}</div>
<div class="kv">
  <div><small>حالة المهمة</small><b>{{ inspection_status_label($inspection->inspection_status) }}</b></div>
  <div><small>الموعد</small><b>{{ $inspection->inspection_date ? ar_date($inspection->inspection_date) : 'لم يحدد' }}</b></div>
  <div><small>السعة والإيجار</small><b>{{ ar_num($inspection->property->capacity) }} أفراد · {{ ar_num($inspection->property->monthly_rent) }} ج.م</b></div>
</div>

@if($inspection->inspector_id === null)
  <div class="panel">
    <h2>استلام المهمة</h2>
    <p class="muted-sm">المهمة غير مسندة لمفتش بعد. استلمها لتظهر في مهامك.</p>
    <form method="POST" action="{{ route('inspector.claim', $inspection) }}">@csrf<button class="btn btn-primary" type="submit">استلام المهمة</button></form>
  </div>
@endif

@if(in_array($inspection->inspection_status, ['requested', 'scheduled', 'in_progress']))
  <div class="panel">
    <h2>تقرير المعاينة</h2>
    <form method="POST" action="{{ route('inspector.submit', $inspection) }}" class="form-grid">
      @csrf
      <div class="field"><label for="score">درجة الفحص (٠–١٠٠)</label><input id="score" name="score" type="number" min="0" max="100" value="{{ old('score', 85) }}" required></div>
      <div class="field"><label>عناصر الفحص</label>
        <label class="muted-sm"><input type="checkbox" name="electricity_ok" value="1" checked> الكهرباء سليمة</label>
        <label class="muted-sm"><input type="checkbox" name="plumbing_ok" value="1" checked> السباكة سليمة</label>
        <label class="muted-sm"><input type="checkbox" name="furniture_ok" value="1" checked> الأثاث مطابق</label>
        <label class="muted-sm"><input type="checkbox" name="safety_ok" value="1" checked> عناصر الأمان متوفرة</label>
      </div>
      <div class="field full"><label for="report">تقرير المعاينة</label><textarea id="report" name="report" rows="5" required>{{ old('report') }}</textarea></div>
      <div class="full"><button class="btn btn-primary" type="submit">إرسال التقرير للإدارة</button></div>
    </form>
  </div>
@else
  <div class="panel">
    <h2>التقرير المسجل</h2>
    <p class="muted-sm">{{ $inspection->report }}</p>
    <div class="kv">
      <div><small>الدرجة</small><b>{{ ar_num($inspection->score) }}</b></div>
      <div><small>الكهرباء</small><b>{{ $inspection->electricity_ok ? 'سليمة' : 'تحتاج معالجة' }}</b></div>
      <div><small>السباكة</small><b>{{ $inspection->plumbing_ok ? 'سليمة' : 'تحتاج معالجة' }}</b></div>
      <div><small>الأثاث</small><b>{{ $inspection->furniture_ok ? 'مطابق' : 'غير مطابق' }}</b></div>
      <div><small>الأمان</small><b>{{ $inspection->safety_ok ? 'متوفر' : 'غير متوفر' }}</b></div>
      <div><small>تاريخ الإكمال</small><b>{{ ar_date($inspection->completed_at) }}</b></div>
    </div>
  </div>
@endif
@endsection
