@extends('layouts.app')
@section('title', 'استكشاف السكن')
@section('view', 'properties')
@section('content')
<div class="container">
  <div class="page-head">
    <span class="eyebrow">اكتشف المكان المناسب</span>
    <h1>السكن الطلابي المعتمد</h1>
    <p>جميع الوحدات الظاهرة هنا اجتازت مراجعة الإدارة والمعاينة الميدانية.</p>
  </div>
  <div class="filter-layout">
    <aside class="filter-box">
      <h3>تصفية النتائج</h3>
      <form method="GET" action="{{ route('properties') }}">
        <div class="field"><label for="filterCity">المدينة أو المنطقة</label><input id="filterCity" name="city" placeholder="المنصورة" value="{{ $filters['city'] ?? '' }}"></div>
        <div class="field"><label for="filterPrice">الحد الأقصى للسعر</label><input id="filterPrice" name="budget" type="number" min="0" placeholder="3000" value="{{ $filters['budget'] ?? '' }}"></div>
        <div class="field"><label for="filterGender">الفئة</label>
          <select id="filterGender" name="audience">
            <option value="">الكل</option>
            <option value="students" @selected(($filters['audience'] ?? '') === 'students')>طلاب</option>
            <option value="female_students" @selected(($filters['audience'] ?? '') === 'female_students')>طالبات</option>
          </select>
        </div>
        <div class="field"><label for="filterUni">الجامعة</label>
          <select id="filterUni" name="university">
            <option value="">كل الجامعات</option>
            @foreach($universities as $uni)
              <option value="{{ $uni->id }}" @selected((string) ($filters['university'] ?? '') === (string) $uni->id)>{{ $uni->name_ar }}</option>
            @endforeach
          </select>
        </div>
        <button class="btn btn-primary" type="submit">تطبيق الفلاتر</button>
        <a class="btn btn-ghost" href="{{ route('properties') }}">إعادة ضبط</a>
      </form>
    </aside>
    <div>
      <div class="section-head"><p id="resultCount">{{ ar_num($properties->count()) }} وحدات متاحة</p></div>
      <div class="property-grid" id="propertyResults">
        @forelse($properties as $property)
          @include('partials.property-card', ['property' => $property])
        @endforeach
      </div>
      @if($properties->isEmpty())
        <div class="empty" id="emptyState">لا توجد وحدات مطابقة. جرّب تعديل الفلاتر.</div>
      @endif
    </div>
  </div>
</div>
@endsection
