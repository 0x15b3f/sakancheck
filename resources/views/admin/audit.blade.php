@extends('layouts.back')
@section('title', 'سجل العمليات')
@section('panel_title', 'إدارة المنصة')
@section('menu')
  <a href="{{ route('admin.dashboard') }}">▦ نظرة عامة</a>
  <a href="{{ route('admin.properties') }}">⌂ الوحدات</a>
  <a href="{{ route('admin.bookings') }}">✓ الحجوزات</a>
  <a href="{{ route('admin.contracts') }}">✎ العقود والمدفوعات</a>
  <a href="{{ route('admin.reviews') }}">★ التقييمات</a>
  <a href="{{ route('admin.users') }}">☺ المستخدمون</a>
  <a class="active" href="{{ route('admin.audit') }}">≡ سجل العمليات</a>
@endsection
@section('content')
<h1>سجل العمليات</h1>
<div class="sub">كل تغيير في حالة وحدة أو حجز أو عقد أو مستخدم مسجل هنا باسم المنفذ ووقته.</div>
<div class="panel">
  <form method="GET" class="inline-field" style="margin-bottom:12px">
    <select name="entity">
      <option value="">كل الكيانات</option>
      @foreach($entities as $type)
        <option value="{{ $type }}" @selected($entity === $type)>{{ $type }}</option>
      @endforeach
    </select>
    <button class="btn btn-outline btn-sm" type="submit">تصفية</button>
  </form>
  <table class="tbl">
    <thead><tr><th>#</th><th>الكيان</th><th>العملية</th><th>المنفذ</th><th>القيم السابقة</th><th>القيم الجديدة</th><th>التاريخ</th></tr></thead>
    <tbody>
    @foreach($logs as $log)
      <tr>
        <td>{{ ar_num($log->id) }}</td>
        <td>{{ $log->entity_type }} #{{ $log->entity_id }}</td>
        <td>{{ $log->action }}</td>
        <td>{{ $log->actor?->full_name ?? 'النظام' }}</td>
        <td class="muted-sm" dir="ltr">{{ $log->old_values ? json_encode($log->old_values, JSON_UNESCAPED_UNICODE) : '—' }}</td>
        <td class="muted-sm" dir="ltr">{{ $log->new_values ? json_encode($log->new_values, JSON_UNESCAPED_UNICODE) : '—' }}</td>
        <td>{{ ar_date($log->created_at) }}</td>
      </tr>
    @endforeach
    </tbody>
  </table>
  @if($logs->hasPages())
    <div class="pager">
      @if($logs->onFirstPage())<span class="disabled">السابق</span>@else<a href="{{ $logs->previousPageUrl() }}">السابق</a>@endif
      <span>{{ ar_num($logs->currentPage()) }} / {{ ar_num($logs->lastPage()) }}</span>
      @if($logs->hasMorePages())<a href="{{ $logs->nextPageUrl() }}">التالي</a>@else<span class="disabled">التالي</span>@endif
    </div>
  @endif
</div>
@endsection
