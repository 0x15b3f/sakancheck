@extends('layouts.back')
@section('title', 'لوحة الباحث عن سكن')
@section('panel_title', 'لوحة الباحث عن سكن')
@section('panel_sub', 'طلباتك ومفضلتك')
@section('menu')
  <a class="active" href="{{ route('dashboard') }}">▦ طلباتي</a>
  <a href="{{ route('properties') }}">⌕ استكشف السكن</a>
  <a href="{{ route('profile.edit') }}">☺ ملفي</a>
@endsection
@section('content')
<h1>أهلًا، {{ auth()->user()->full_name }}</h1>
<div class="sub">تابع طلبات الحجز والعقود والوحدات المفضلة من مكان واحد.</div>
<div class="stat-row">
  <div class="stat-card"><small>إجمالي الطلبات</small><b>{{ ar_num($stats['total']) }}</b></div>
  <div class="stat-card"><small>طلبات نشطة</small><b>{{ ar_num($stats['active']) }}</b></div>
  <div class="stat-card"><small>حجوزات مؤكدة</small><b>{{ ar_num($stats['confirmed']) }}</b></div>
  <div class="stat-card"><small>المفضلة</small><b>{{ ar_num($stats['favorites']) }}</b></div>
</div>

<div class="panel">
  <h2>طلبات الحجز</h2>
  @if($bookings->isEmpty())
    <p class="muted-sm">لا توجد طلبات بعد. ابدأ من <a href="{{ route('properties') }}">استكشاف السكن</a>.</p>
  @else
    <table class="tbl">
      <thead><tr><th>الوحدة</th><th>الفترة</th><th>المقيمون</th><th>الحالة</th><th>العقد</th><th></th></tr></thead>
      <tbody>
      @foreach($bookings as $booking)
        <tr>
          <td><a href="{{ route('properties.show', $booking->property) }}">{{ $booking->property->title }}</a></td>
          <td>{{ ar_date($booking->booking_start) }} — {{ ar_date($booking->booking_end) }}</td>
          <td>{{ ar_num($booking->occupants) }}</td>
          <td>
            <span class="badge {{ $booking->booking_status === 'confirmed' ? 'ok' : ($booking->booking_status === 'rejected' || $booking->booking_status === 'cancelled' ? 'bad' : 'warn') }}">{{ booking_status_label($booking->booking_status) }}</span>
            @if($booking->rejection_reason)<div class="muted-sm">{{ $booking->rejection_reason }}</div>@endif
          </td>
          <td>
            @if($booking->contract)
              <a class="btn btn-outline btn-sm" href="{{ route('contracts.show', $booking->contract) }}">عرض العقد</a>
            @else
              <span class="muted-sm">—</span>
            @endif
          </td>
          <td>
            @if(in_array($booking->booking_status, ['requested', 'owner_approved']))
              <form method="POST" action="{{ route('bookings.cancel', $booking) }}" data-confirm="تأكيد إلغاء الطلب؟">@csrf<button class="btn btn-ghost btn-sm" type="submit">إلغاء</button></form>
            @endif
            @if(in_array($booking->booking_status, ['confirmed', 'completed']) && ! $booking->property->reviews->where('renter_id', auth()->id())->count())
              <form method="POST" action="{{ route('reviews.store', $booking) }}" class="inline-field">@csrf
                <select name="rating" aria-label="التقييم"><option value="5">٥</option><option value="4">٤</option><option value="3">٣</option><option value="2">٢</option><option value="1">١</option></select>
                <input name="comment" placeholder="تعليق قصير">
                <button class="btn btn-primary btn-sm" type="submit">تقييم</button>
              </form>
            @endif
          </td>
        </tr>
      @endforeach
      </tbody>
    </table>
  @endif
</div>

<div class="panel">
  <h2>المفضلة</h2>
  @if($favorites->isEmpty())
    <p class="muted-sm">لم تضف وحدات للمفضلة بعد.</p>
  @else
    <table class="tbl">
      <thead><tr><th>الوحدة</th><th>الإيجار</th><th>الحالة</th><th></th></tr></thead>
      <tbody>
      @foreach($favorites as $favorite)
        <tr>
          <td>{{ $favorite->property->title }}<div class="muted-sm">{{ $favorite->property->area }}، {{ $favorite->property->governorate }}</div></td>
          <td>{{ ar_num($favorite->property->monthly_rent) }} ج.م</td>
          <td><span class="badge {{ $favorite->property->isPublished() ? 'ok' : 'warn' }}">{{ property_status_label($favorite->property->property_status) }}</span></td>
          <td><a class="btn btn-outline btn-sm" href="{{ route('properties.show', $favorite->property) }}">التفاصيل</a></td>
        </tr>
      @endforeach
      </tbody>
    </table>
  @endif
</div>
@endsection
