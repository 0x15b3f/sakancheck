@extends('layouts.back')
@section('title', 'العقود والمدفوعات')
@section('panel_title', 'إدارة المنصة')
@section('menu')
  <a href="{{ route('admin.dashboard') }}">▦ نظرة عامة</a>
  <a href="{{ route('admin.properties') }}">⌂ الوحدات</a>
  <a href="{{ route('admin.bookings') }}">✓ الحجوزات</a>
  <a class="active" href="{{ route('admin.contracts') }}">✎ العقود والمدفوعات</a>
  <a href="{{ route('admin.reviews') }}">★ التقييمات</a>
  <a href="{{ route('admin.users') }}">☺ المستخدمون</a>
  <a href="{{ route('admin.audit') }}">≡ سجل العمليات</a>
@endsection
@section('content')
<h1>العقود والمدفوعات</h1>
<div class="sub">تسجيل الدفعات المستحقة وتأكيد سدادها.</div>
@foreach($contracts as $contract)
  <div class="panel">
    <h2>{{ $contract->contract_number }} — {{ $contract->booking->property->title }}</h2>
    <div class="kv">
      <div><small>الطالب</small><b>{{ $contract->booking->renter->full_name }}</b></div>
      <div><small>الفترة</small><b>{{ ar_date($contract->start_date) }} — {{ ar_date($contract->end_date) }}</b></div>
      <div><small>الحالة</small><b>{{ contract_status_label($contract->contract_status) }}</b></div>
    </div>
    <table class="tbl">
      <thead><tr><th>المبلغ</th><th>الطريقة</th><th>الاستحقاق</th><th>الحالة</th><th></th></tr></thead>
      <tbody>
      @foreach($contract->payments as $payment)
        <tr>
          <td>{{ ar_num($payment->amount) }} ج.م</td>
          <td>{{ ['cash' => 'نقدي', 'bank_transfer' => 'تحويل بنكي', 'wallet' => 'محفظة'][$payment->method] }}</td>
          <td>{{ ar_date($payment->due_date) }}</td>
          <td><span class="badge {{ $payment->payment_status === 'paid' ? 'ok' : 'warn' }}">{{ payment_status_label($payment->payment_status) }}</span></td>
          <td>
            @if($payment->payment_status !== 'paid')
              <form method="POST" action="{{ route('admin.payments.paid', $payment) }}">@csrf<button class="btn btn-primary btn-sm" type="submit">تسجيل السداد</button></form>
            @endif
          </td>
        </tr>
      @endforeach
      </tbody>
    </table>
    <form method="POST" action="{{ route('admin.payments.store', $contract) }}" class="inline-field" style="margin-top:12px">
      @csrf
      <input name="amount" type="number" min="1" placeholder="المبلغ" required>
      <select name="method"><option value="cash">نقدي</option><option value="bank_transfer">تحويل بنكي</option><option value="wallet">محفظة</option></select>
      <input name="due_date" type="date" required>
      <button class="btn btn-outline btn-sm" type="submit">إضافة دفعة مستحقة</button>
    </form>
  </div>
@endforeach
@endsection
