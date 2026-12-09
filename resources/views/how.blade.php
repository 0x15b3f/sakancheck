@extends('layouts.app')
@section('title', 'كيف نعمل؟')
@section('view', 'how')
@section('content')
<div class="container">
  <div class="page-head">
    <span class="eyebrow">خطوات واضحة</span>
    <h1>كيف تعمل السكن الآمن؟</h1>
    <p>من تسجيل الوحدة حتى تأكيد الحجز، كل طرف له دور واضح.</p>
  </div>
  <div class="steps">
    <div class="step"><strong>01</strong><h3>إضافة الوحدة</h3><p>يسجل المالك بيانات الوحدة والخدمات والسعر والسعة والتوافر.</p></div>
    <div class="step"><strong>02</strong><h3>المعاينة الميدانية</h3><p>تسند الإدارة مهمة لمفتش يفحص الوحدة ويرفع تقريرًا موثقًا بدرجة الفحص.</p></div>
    <div class="step"><strong>03</strong><h3>اعتماد الإعلان</h3><p>تراجع الإدارة التقرير، ولا يظهر الإعلان للطلاب إلا بعد الاعتماد.</p></div>
    <div class="step"><strong>04</strong><h3>طلب الحجز</h3><p>يرسل الطالب طلبًا، يوافق المالك أو يرفض، ثم تعتمد الإدارة الحجز نهائيًا ويُوقّع العقد.</p></div>
  </div>
  <section class="section">
    <div class="feature"><h3>ماذا تعني شارة «تم التحقق»؟</h3><p>تعني أن الوحدة خضعت لمعاينة ميدانية وفق قائمة فحص تشمل الكهرباء والسباكة والأثاث والنظافة والتهوية وعناصر الأمان، وأن الإدارة راجعت التقرير واعتمدت الإعلان. الشارة مرتبطة بتاريخ تقرير المعاينة ولا تعني ضمانًا قانونيًا أو ماليًا خارج نطاق الفحص الموثق.</p></div>
  </section>
</div>
<div class="container">
  <div class="cta">
    <div><h2>عندك سؤال قبل ما تحجز؟</h2><p>فريق الدعم متاح للرد على أسئلة الوحدات والمعاينة والحجز.</p></div>
    <button class="btn btn-teal" type="button" onclick="document.getElementById('supportFab').click()">تحدث مع الدعم</button>
  </div>
</div>
@endsection
