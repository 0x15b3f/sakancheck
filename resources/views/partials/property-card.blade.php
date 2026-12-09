@php
  $rating = $property->averageRating();
  $image = $property->cover_image ? asset('assets/img/'.$property->cover_image) : asset('assets/img/apt-living.jpg');
@endphp
<article class="property-card">
  <div class="property-img">
    <img src="{{ $image }}" alt="{{ $property->title }}" onerror="this.src='{{ asset('assets/img/logo.png') }}'">
    <span class="image-note">صورة توضيحية</span>
    @if($property->property_status === 'published')
      <span class="verified">✓ سكن تم التحقق منه</span>
    @else
      <span class="verified">{{ property_status_label($property->property_status) }}</span>
    @endif
  </div>
  <div class="property-body">
    <h3>{{ $property->title }}</h3>
    <div class="muted">⌖ {{ $property->area }}، {{ $property->governorate }}</div>
    <div class="property-meta">
      <span>▦ {{ ar_num($property->bedrooms) }} غرف</span>
      <span>♙ {{ ar_num($property->capacity) }} أفراد</span>
      <span>★ {{ $rating ? ar_num($rating, 1) : 'جديد' }}</span>
    </div>
    <div class="card-foot">
      <div class="price">{{ ar_num($property->monthly_rent) }} ج.م <small>/ شهريًا</small></div>
      <a class="btn btn-outline" href="{{ route('properties.show', $property) }}">التفاصيل</a>
    </div>
  </div>
</article>
