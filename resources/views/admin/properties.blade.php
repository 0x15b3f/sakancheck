@extends('layouts.back')
@section('title', 'إدارة الوحدات')
@section('panel_title', 'إدارة المنصة')
@section('menu')
  <a href="{{ route('admin.dashboard') }}">▦ نظرة عامة</a>
  <a class="active" href="{{ route('admin.properties') }}">⌂ الوحدات</a>
  <a href="{{ route('admin.bookings') }}">✓ الحجوزات</a>
  <a href="{{ route('admin.contracts') }}">✎ العقود والمدفوعات</a>
  <a href="{{ route('admin.reviews') }}">★ التقييمات</a>
  <a href="{{ route('admin.users') }}">☺ المستخدمون</a>
  <a href="{{ route('admin.audit') }}">≡ سجل العمليات</a>
@endsection
@section('content')
<h1>الوحدات</h1>
<div class="sub">الاعتماد لا يتم إلا بعد تقرير معاينة مكتمل.</div>
<div class="panel">
  <form method="GET" class="inline-field" style="margin-bottom:12px">
    <select name="status">
      <option value="">كل الحالات</option>
      @foreach(['pending_review','published','rejected','draft','reserved','rented','archived'] as $status)
        <option value="{{ $status }}" @selected(request('status') === $status)>{{ property_status_label($status) }}</option>
      @endforeach
    </select>
    <button class="btn btn-outline btn-sm" type="submit">تصفية</button>
  </form>
  <table class="tbl">
    <thead><tr><th>الوحدة</th><th>المالك</th><th>المنطقة</th><th>الإيجار</th><th>الحالة</th><th>المعاينة</th><th>إجراءات</th></tr></thead>
    <tbody>
    @foreach($properties as $property)
      @php($done = $property->inspections->where('inspection_status', 'completed')->sortByDesc('completed_at')->first())
      <tr>
        <td>{{ $property->title }}</td>
        <td>{{ $property->owner->full_name }}</td>
        <td>{{ $property->area }}، {{ $property->governorate }}</td>
        <td>{{ ar_num($property->monthly_rent) }} ج.م</td>
        <td><span class="badge {{ $property->isPublished() ? 'ok' : ($property->property_status === 'rejected' ? 'bad' : 'warn') }}">{{ property_status_label($property->property_status) }}</span></td>
        <td>{{ $done ? ar_num($done->score).' — '.ar_date($done->completed_at) : 'لا يوجد تقرير مكتمل' }}</td>
        <td>
          <div class="row-actions">
            @if($property->property_status === 'pending_review')
              <form method="POST" action="{{ route('admin.properties.decision', $property) }}">@csrf<input type="hidden" name="decision" value="approve"><button class="btn btn-primary btn-sm" type="submit" @disabled(! $done)>اعتماد</button></form>
              <form method="POST" action="{{ route('admin.properties.decision', $property) }}" class="inline-field">@csrf<input type="hidden" name="decision" value="reject"><input name="reason" placeholder="سبب الرفض"><button class="btn btn-ghost btn-sm" type="submit">رفض</button></form>
            @endif
            <form method="POST" action="{{ route('admin.properties.assign', $property) }}" class="inline-field">@csrf
              <select name="inspector_id" aria-label="المفتش">
                @foreach(\App\Models\User::whereHas('roles', fn ($q) => $q->where('role_code', 'inspector'))->orderBy('full_name')->get() as $inspector)
                  <option value="{{ $inspector->id }}">{{ $inspector->full_name }}</option>
                @endforeach
              </select>
              <button class="btn btn-outline btn-sm" type="submit">إسناد معاينة</button>
            </form>
          </div>
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
</div>
@endsection
