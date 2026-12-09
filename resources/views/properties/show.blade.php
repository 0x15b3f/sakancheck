@extends('layouts.app')
@section('title', $property->title)
@section('view', 'details')
@section('content')
<div class="container" style="padding:35px 0 65px">
  <div class="detail-layout">
    <div>
      <img class="detail-hero" src="{{ $property->cover_image ? asset('assets/img/'.$property->cover_image) : asset('assets/img/apt-living.jpg') }}" alt="{{ $property->title }}">
      <div class="thumbs">
        <img src="{{ asset('assets/img/apt-living.jpg') }}" alt="">
        <img src="{{ asset('assets/img/apt-shared-bedroom.jpg') }}" alt="">
        <img src="{{ asset('assets/img/apt-kitchen.jpg') }}" alt="">
      </div>
    </div>
    <div class="detail-info">
      <span class="eyebrow">{{ $property->isPublished() ? '✓ تم التحقق ميدانيًا' : property_status_label($property->property_status) }}</span>
      <h1>{{ $property->title }}</h1>
      <div class="muted">⌖ {{ $property->area }}، {{ $property->governorate }}</div>
      <div class="price" style="margin-top:18px"><span>{{ ar_num($property->monthly_rent) }} ج.م</span> <small>/ شهريًا</small></div>
      <p>{{ $property->description ?: 'وحدة سكنية مناسبة للطلاب، مع تفاصيل واضحة عن المساحة والخدمات والتوافر.' }}</p>
      <p class="muted">الخدمات: {{ $property->services ?: 'غير محددة' }} · النوع: {{ property_type_label($property->property_type) }} · الفئة: {{ audience_label($property->audience) }}</p>
      @if($property->university)<p class="muted">الجامعة القريبة: {{ $property->university->name_ar }}</p>@endif
      <div class="info-grid">
        <div class="info-chip">عدد الغرف<b>{{ ar_num($property->bedrooms) }} غرف</b></div>
        <div class="info-chip">السعة<b>{{ ar_num($property->capacity) }} أفراد</b></div>
        <div class="info-chip">الحمامات<b>{{ ar_num($property->bathrooms ?: 1) }}</b></div>
        <div class="info-chip">التقييم<b>★ {{ $rating ? ar_num($rating, 1) : 'جديد' }}</b></div>
      </div>
      <div class="panel">
        <h3>تقرير التحقق</h3>
        <p class="muted">{{ $inspection?->report ?: 'لم يتم إصدار تقرير معاينة بعد.' }}</p>
        @if($inspection)
          <small class="muted">درجة الفحص: {{ ar_num($inspection->score, 0) }} من ١٠٠ — تاريخ التقرير: {{ ar_date($inspection->completed_at) }}</small>
        @endif
        <small class="muted" style="display:block;margin-top:6px">لا تظهر الوحدة في نتائج الطلاب إلا بعد اعتماد الإدارة.</small>
      </div>

      @auth
        @if(auth()->user()->hasRole('renter'))
          <div class="panel">
            <h3>طلب حجز</h3>
            @if($canBook)
              <form method="POST" action="{{ route('bookings.store', $property) }}" class="form-grid">
                @csrf
                <div class="field"><label for="booking_start">تاريخ البداية</label><input id="booking_start" type="date" name="booking_start" value="{{ old('booking_start') }}" required></div>
                <div class="field"><label for="booking_end">تاريخ النهاية</label><input id="booking_end" type="date" name="booking_end" value="{{ old('booking_end') }}" required></div>
                <div class="field"><label for="occupants">عدد المقيمين</label><input id="occupants" type="number" name="occupants" min="1" max="{{ $property->capacity }}" value="{{ old('occupants', 1) }}" required></div>
                <div class="field full"><label for="notes">ملاحظات</label><input id="notes" name="notes" value="{{ old('notes') }}" placeholder="أي تفاصيل تساعد المالك"></div>
                <div class="full"><button class="btn btn-primary" type="submit">إرسال طلب الحجز</button></div>
              </form>
            @else
              <p class="muted">لديك طلب نشط على هذه الوحدة، أو الوحدة غير معتمدة للحجز حاليًا. تابع طلباتك من <a href="{{ route('dashboard') }}">لوحة حسابك</a>.</p>
            @endif
          </div>
        @endif
        <div class="action-row">
          <form method="POST" action="{{ route('favorites.toggle', $property) }}">@csrf<button class="btn btn-ghost" type="submit">{{ $isFavorite ? '★ إزالة من المفضلة' : '☆ أضف إلى المفضلة' }}</button></form>
        </div>
      @else
        <div class="action-row">
          <a class="btn btn-primary" href="{{ route('login') }}">سجل الدخول للحجز</a>
          <a class="btn btn-outline" href="{{ route('register') }}">إنشاء حساب</a>
        </div>
      @endauth

      @if($reviews->isNotEmpty())
        <div class="panel">
          <h3>تقييمات ساكنين سابقين</h3>
          @foreach($reviews as $review)
            <div class="kv" style="grid-template-columns:1fr">
              <div><small>{{ $review->renter?->full_name }}</small><b>★ {{ ar_num($review->rating) }}</b><p class="muted-sm">{{ $review->comment }}</p></div>
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
@endsection
