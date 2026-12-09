@extends('layouts.back')
@section('title', 'عقد '.$contract->contract_number)
@section('panel_title', 'العقد')
@section('menu')
  <a href="{{ auth()->user()->homeRoute() }}">▦ لوحتي</a>
@endsection
@section('content')
<h1>عقد إيجار — {{ $contract->contract_number }}</h1>
<div class="sub">{{ $contract->booking->property->title }} · {{ $contract->booking->property->area }}، {{ $contract->booking->property->governorate }}</div>
<div class="kv">
  <div><small>الطالب</small><b>{{ $contract->booking->renter->full_name }}</b></div>
  <div><small>المالك</small><b>{{ $contract->booking->property->owner->full_name }}</b></div>
  <div><small>الإيجار الشهري</small><b>{{ ar_num($contract->monthly_rent) }} ج.م</b></div>
  <div><small>التأمين</small><b>{{ ar_num($contract->deposit) }} ج.م</b></div>
  <div><small>الفترة</small><b>{{ ar_date($contract->start_date) }} — {{ ar_date($contract->end_date) }}</b></div>
  <div><small>الحالة</small><b>{{ contract_status_label($contract->contract_status) }}</b></div>
</div>
<div class="panel">
  <h2>الشروط</h2>
  <p class="muted-sm">{{ $contract->terms }}</p>
  <h3>التوقيعات</h3>
  <p class="muted-sm">الطالب: {{ $contract->renter_signed_at ? ar_date($contract->renter_signed_at) : 'لم يوقّع بعد' }} — المالك: {{ $contract->owner_signed_at ? ar_date($contract->owner_signed_at) : 'لم يوقّع بعد' }}</p>
  @if(! $contract->isSigned())
    <form method="POST" action="{{ route('contracts.sign', $contract) }}">@csrf<button class="btn btn-primary" type="submit">توقيع العقد</button></form>
  @endif
</div>
@if($contract->payments->isNotEmpty())
  <div class="panel">
    <h2>الدفعات</h2>
    <table class="tbl">
      <thead><tr><th>المبلغ</th><th>الاستحقاق</th><th>الحالة</th><th>تاريخ السداد</th></tr></thead>
      <tbody>
      @foreach($contract->payments as $payment)
        <tr><td>{{ ar_num($payment->amount) }} ج.م</td><td>{{ ar_date($payment->due_date) }}</td><td>{{ payment_status_label($payment->payment_status) }}</td><td>{{ $payment->paid_at ? ar_date($payment->paid_at) : '—' }}</td></tr>
      @endforeach
      </tbody>
    </table>
  </div>
@endif
@endsection
