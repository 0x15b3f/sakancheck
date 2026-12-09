@extends('layouts.back')
@section('title', 'لوحة المالك')
@section('panel_title', 'لوحة المالك')
@section('panel_sub', 'وحداتك وطلبات الحجز')
@section('menu')
  <a class="active" href="{{ route('owner.dashboard') }}">▦ وحداتي</a>
  <a href="{{ route('owner.properties.create') }}">＋ إضافة وحدة</a>
  <a href="{{ route('profile.edit') }}">☺ ملفي</a>
@endsection
@section('content')
<h1>وحداتي وطلبات الحجز</h1>
<div class="sub">سجّل وحداتك، تابع المعاينة والاعتماد، ووافق على طلبات الطلاب.</div>
<div class="stat-row">
  <div class="stat-card"><small>إجمالي الوحدات</small><b>{{ ar_num($stats['properties']) }}</b></div>
  <div class="stat-card"><small>معتمدة ومنشورة</small><b>{{ ar_num($stats['published']) }}</b></div>
  <div class="stat-card"><small>طلبات بانتظار قرارك</small><b>{{ ar_num($stats['requests']) }}</b></div>
  <div class="stat-card"><small>حجوزات مؤكدة</small><b>{{ ar_num($stats['confirmed']) }}</b></div>
</div>

<div class="panel">
  <h2>وحداتي</h2>
  @if($properties->isEmpty())
    <p class="muted-sm">لا توجد وحدات مسجلة. <a href="{{ route('owner.properties.create') }}">أضف أول وحدة</a>.</p>
  @else
    <table class="tbl">
      <thead><tr><th>الوحدة</th><th>المنطقة</th><th>الإيجار</th><th>السعة</th><th>الحالة</th><th>آخر معاينة</th><th></th></tr></thead>
      <tbody>
      @foreach($properties as $property)
        @php($inspection = $property->inspections->where('inspection_status', 'completed')->sortByDesc('completed_at')->first())
        <tr>
          <td>{{ $property->title }}</td>
          <td>{{ $property->area }}، {{ $property->governorate }}</td>
          <td>{{ ar_num($property->monthly_rent) }} ج.م</td>
          <td>{{ ar_num($property->capacity) }}</td>
          <td><span class="badge {{ $property->isPublished() ? 'ok' : ($property->property_status === 'rejected' ? 'bad' : 'warn') }}">{{ property_status_label($property->property_status) }}</span></td>
          <td>{{ $inspection ? ar_date($inspection->completed_at).' — '.ar_num($inspection->score) : 'لم تُعتمد بعد' }}</td>
          <td class="row-actions">
            <a class="btn btn-outline btn-sm" href="{{ route('owner.properties.edit', $property) }}">تعديل</a>
            @if($property->isPublished())<a class="btn btn-ghost btn-sm" href="{{ route('properties.show', $property) }}">عرض</a>@endif
          </td>
        </tr>
      @endforeach
      </tbody>
    </table>
  @endif
</div>

<div class="panel">
  <h2>طلبات الحجز على وحداتي</h2>
  @if($bookings->isEmpty())
    <p class="muted-sm">لا توجد طلبات حتى الآن.</p>
  @else
    <table class="tbl">
      <thead><tr><th>الوحدة</th><th>الطالب</th><th>الفترة</th><th>المقيمون</th><th>الحالة</th><th>قرار / عقد</th></tr></thead>
      <tbody>
      @foreach($bookings as $booking)
        <tr>
          <td>{{ $booking->property->title }}</td>
          <td>{{ $booking->renter->full_name }}<div class="muted-sm" dir="ltr" style="text-align:right">{{ $booking->renter->phone }}</div></td>
          <td>{{ ar_date($booking->booking_start) }} — {{ ar_date($booking->booking_end) }}</td>
          <td>{{ ar_num($booking->occupants) }}</td>
          <td><span class="badge {{ $booking->booking_status === 'confirmed' ? 'ok' : (in_array($booking->booking_status, ['rejected','cancelled']) ? 'bad' : 'warn') }}">{{ booking_status_label($booking->booking_status) }}</span></td>
          <td>
            @if($booking->booking_status === 'requested')
              <div class="row-actions">
                <form method="POST" action="{{ route('owner.bookings.decision', $booking) }}">@csrf<input type="hidden" name="decision" value="approve"><button class="btn btn-primary btn-sm" type="submit">موافقة</button></form>
                <form method="POST" action="{{ route('owner.bookings.decision', $booking) }}" class="inline-field">@csrf<input type="hidden" name="decision" value="reject"><input name="reason" placeholder="سبب الرفض"><button class="btn btn-ghost btn-sm" type="submit">رفض</button></form>
              </div>
            @elseif($booking->booking_status === 'confirmed' && ! $booking->contract)
              <form method="POST" action="{{ route('owner.bookings.contract', $booking) }}" class="inline-field">@csrf
                <input name="deposit" type="number" min="0" placeholder="التأمين" value="{{ (int) $booking->property->monthly_rent }}">
                <button class="btn btn-primary btn-sm" type="submit">إنشاء عقد</button>
              </form>
            @elseif($booking->contract)
              <a class="btn btn-outline btn-sm" href="{{ route('contracts.show', $booking->contract) }}">{{ $booking->contract->contract_number }}</a>
            @else
              <span class="muted-sm">—</span>
            @endif
          </td>
        </tr>
      @endforeach
      </tbody>
    </table>
  @endif
</div>
@endsection
