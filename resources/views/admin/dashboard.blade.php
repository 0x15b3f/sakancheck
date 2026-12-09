@extends('layouts.back')
@section('title', 'لوحة الإدارة')
@section('panel_title', 'إدارة المنصة')
@section('panel_sub', 'المراجعة والاعتماد')
@section('menu')
  <a class="active" href="{{ route('admin.dashboard') }}">▦ نظرة عامة</a>
  <a href="{{ route('admin.properties') }}">⌂ الوحدات</a>
  <a href="{{ route('admin.bookings') }}">✓ الحجوزات</a>
  <a href="{{ route('admin.contracts') }}">✎ العقود والمدفوعات</a>
  <a href="{{ route('admin.reviews') }}">★ التقييمات</a>
  <a href="{{ route('admin.users') }}">☺ المستخدمون</a>
  <a href="{{ route('admin.audit') }}">≡ سجل العمليات</a>
@endsection
@section('content')
<h1>نظرة عامة</h1>
<div class="sub">كل الأرقام محسوبة من قاعدة البيانات مباشرة.</div>
<div class="stat-row">
  <div class="stat-card"><small>إجمالي الوحدات</small><b>{{ ar_num($stats['properties']) }}</b></div>
  <div class="stat-card"><small>بانتظار المراجعة</small><b>{{ ar_num($stats['pending']) }}</b></div>
  <div class="stat-card"><small>المستخدمون</small><b>{{ ar_num($stats['users']) }}</b></div>
  <div class="stat-card"><small>حجوزات مؤكدة</small><b>{{ ar_num($stats['confirmed']) }}</b></div>
</div>

<div class="panel">
  <h2>وحدات بانتظار الاعتماد</h2>
  @if($queue->isEmpty())
    <p class="muted-sm">لا توجد وحدات بانتظار المراجعة.</p>
  @else
    <table class="tbl">
      <thead><tr><th>الوحدة</th><th>المالك</th><th>المنطقة</th><th>الإيجار</th><th>إجراء</th></tr></thead>
      <tbody>
      @foreach($queue as $property)
        <tr>
          <td>{{ $property->title }}</td>
          <td>{{ $property->owner->full_name }}</td>
          <td>{{ $property->area }}، {{ $property->governorate }}</td>
          <td>{{ ar_num($property->monthly_rent) }} ج.م</td>
          <td><a class="btn btn-outline btn-sm" href="{{ route('admin.properties', ['status' => 'pending_review']) }}">مراجعة</a></td>
        </tr>
      @endforeach
      </tbody>
    </table>
  @endif
</div>

<div class="panel">
  <h2>حجوزات بانتظار اعتماد الإدارة</h2>
  @if($awaitingAdmin->isEmpty())
    <p class="muted-sm">لا توجد حجوزات بانتظار الاعتماد النهائي.</p>
  @else
    <table class="tbl">
      <thead><tr><th>الوحدة</th><th>الطالب</th><th>الفترة</th><th>إجراء</th></tr></thead>
      <tbody>
      @foreach($awaitingAdmin as $booking)
        <tr>
          <td>{{ $booking->property->title }}</td>
          <td>{{ $booking->renter->full_name }}</td>
          <td>{{ ar_date($booking->booking_start) }} — {{ ar_date($booking->booking_end) }}</td>
          <td class="row-actions">
            <form method="POST" action="{{ route('admin.bookings.decision', $booking) }}">@csrf<input type="hidden" name="decision" value="confirm"><button class="btn btn-primary btn-sm" type="submit">تأكيد</button></form>
            <form method="POST" action="{{ route('admin.bookings.decision', $booking) }}" class="inline-field">@csrf<input type="hidden" name="decision" value="reject"><input name="reason" placeholder="سبب الرفض"><button class="btn btn-ghost btn-sm" type="submit">رفض</button></form>
          </td>
        </tr>
      @endforeach
      </tbody>
    </table>
  @endif
</div>

<div class="panel">
  <h2>آخر العمليات</h2>
  <table class="tbl">
    <thead><tr><th>العملية</th><th>الكيان</th><th>المنفذ</th><th>التاريخ</th></tr></thead>
    <tbody>
    @foreach($recentAudit as $log)
      <tr><td>{{ $log->action }}</td><td>{{ $log->entity_type }} #{{ $log->entity_id }}</td><td>{{ $log->actor?->full_name ?? 'النظام' }}</td><td>{{ ar_date($log->created_at) }}</td></tr>
    @endforeach
    </tbody>
  </table>
</div>
@endsection
