@extends('layouts.back')
@section('title', 'الحجوزات')
@section('panel_title', 'إدارة المنصة')
@section('menu')
  <a href="{{ route('admin.dashboard') }}">▦ نظرة عامة</a>
  <a href="{{ route('admin.properties') }}">⌂ الوحدات</a>
  <a class="active" href="{{ route('admin.bookings') }}">✓ الحجوزات</a>
  <a href="{{ route('admin.contracts') }}">✎ العقود والمدفوعات</a>
  <a href="{{ route('admin.reviews') }}">★ التقييمات</a>
  <a href="{{ route('admin.users') }}">☺ المستخدمون</a>
  <a href="{{ route('admin.audit') }}">≡ سجل العمليات</a>
@endsection
@section('content')
<h1>الحجوزات</h1>
<div class="sub">التأكيد النهائي بعد موافقة المالك، والإنهاء بعد التأكيد.</div>
<div class="panel">
  <table class="tbl">
    <thead><tr><th>#</th><th>الوحدة</th><th>الطالب</th><th>الفترة</th><th>الحالة</th><th>العقد</th><th>إجراء</th></tr></thead>
    <tbody>
    @foreach($bookings as $booking)
      <tr>
        <td>{{ ar_num($booking->id) }}</td>
        <td>{{ $booking->property->title }}</td>
        <td>{{ $booking->renter->full_name }}</td>
        <td>{{ ar_date($booking->booking_start) }} — {{ ar_date($booking->booking_end) }}</td>
        <td><span class="badge {{ $booking->booking_status === 'confirmed' ? 'ok' : (in_array($booking->booking_status, ['rejected','cancelled']) ? 'bad' : 'warn') }}">{{ booking_status_label($booking->booking_status) }}</span></td>
        <td>{{ $booking->contract?->contract_number ?? '—' }}</td>
        <td class="row-actions">
          @if($booking->booking_status === 'owner_approved')
            <form method="POST" action="{{ route('admin.bookings.decision', $booking) }}">@csrf<input type="hidden" name="decision" value="confirm"><button class="btn btn-primary btn-sm" type="submit">تأكيد</button></form>
            <form method="POST" action="{{ route('admin.bookings.decision', $booking) }}" class="inline-field">@csrf<input type="hidden" name="decision" value="reject"><input name="reason" placeholder="سبب الرفض"><button class="btn btn-ghost btn-sm" type="submit">رفض</button></form>
          @elseif($booking->booking_status === 'confirmed')
            <form method="POST" action="{{ route('admin.bookings.decision', $booking) }}">@csrf<input type="hidden" name="decision" value="complete"><button class="btn btn-outline btn-sm" type="submit">إنهاء</button></form>
          @else
            <span class="muted-sm">—</span>
          @endif
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
</div>
@endsection
