@extends('layouts.app')
@section('title', 'منصة السكن الطلابي الموثوق')
@section('view', 'home')
@section('content')
<section class="hero">
  <div class="hero-inner">
    <div>
      <span class="eyebrow">سكن موثوق. قرار مطمئن.</span>
      <h1>مشوارك الجامعي<br>يبدأ من <span style="color:#45d8c4">سكن آمن</span></h1>
      <p>اكتشف سكنًا طلابيًا تمت معاينته ميدانيًا، وقارن بين الخيارات، واحجز بثقة من خلال منصة تجمع الطالب والمالك وفريق المعاينة في مكان واحد.</p>
      <form class="search-panel" method="GET" action="{{ route('properties') }}">
        <div class="field"><label for="homeCity">المدينة أو المنطقة</label><input id="homeCity" name="city" placeholder="مثال: المنصورة" value="{{ request('city') }}"></div>
        <div class="field"><label for="homeBudget">الميزانية الشهرية</label><input id="homeBudget" name="budget" type="number" min="0" placeholder="2500" value="{{ request('budget') }}"></div>
        <div class="field"><label for="homeType">نوع السكن</label>
          <select id="homeType" name="audience"><option value="">الكل</option><option value="students">طلاب</option><option value="female_students">طالبات</option></select>
        </div>
        <button class="btn btn-teal" type="submit">ابحث الآن ←</button>
      </form>
    </div>
    <div class="hero-visual">
      <img src="{{ asset('assets/img/apt-bedroom-study.jpg') }}" alt="سكن طلابي عصري">
      <div class="floating-note">✓ كل وحدة معتمدة لها تقرير معاينة</div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div><span class="eyebrow">خيارات موثوقة</span><h2>سكن مميز تم التحقق منه</h2><p>عقارات اجتازت المعاينة الميدانية ويمكنك استكشاف تفاصيلها.</p></div>
      <a class="text-link" href="{{ route('properties') }}">عرض كل الوحدات ←</a>
    </div>
    <div class="cards">
      @forelse($properties as $property)
        @include('partials.property-card', ['property' => $property])
      @empty
        <div class="empty">لا توجد وحدات معتمدة منشورة حتى الآن.</div>
      @endforelse
    </div>
  </div>
</section>

<section class="section" style="background:#edf4f6">
  <div class="container">
    <div class="section-head"><div><span class="eyebrow">لماذا السكن الآمن؟</span><h2>الثقة جزء من كل خطوة</h2></div></div>
    <div class="features">
      <div class="feature"><div class="feature-icon">⌕</div><h3>معاينة ميدانية فعلية</h3><p>فريق متخصص يفحص الكهرباء والسباكة والأثاث والنظافة وعناصر الأمان قبل اعتماد الوحدة.</p></div>
      <div class="feature"><div class="feature-icon">✦</div><h3>بيانات واضحة لكل وحدة</h3><p>السعر والسعة والخدمات وتقرير المعاينة معروضة قبل الحجز، بدون مفاجآت.</p></div>
      <div class="feature"><div class="feature-icon">✓</div><h3>حجز بخطوات واضحة</h3><p>طلبك يمر بموافقة المالك ثم مراجعة الإدارة قبل تأكيد الحجز النهائي.</p></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid-stats">
      <div class="info-chip">وحدات معتمدة<b>{{ ar_num($stats['properties']) }}</b></div>
      <div class="info-chip">معاينات مكتملة<b>{{ ar_num($stats['inspections']) }}</b></div>
      <div class="info-chip">ملّاك مسجلون<b>{{ ar_num($stats['owners']) }}</b></div>
      <div class="info-chip">حجوزات مؤكدة<b>{{ ar_num($stats['bookings']) }}</b></div>
    </div>
  </div>
</section>

<div class="container">
  <div class="cta">
    <div><h2>ابدأ رحلة البحث عن سكنك</h2><p>قارن الخيارات المعتمدة واتخذ قرارك بمعلومات واضحة.</p></div>
    <a class="btn btn-teal" href="{{ route('properties') }}">استكشف الوحدات</a>
  </div>
</div>
@endsection
