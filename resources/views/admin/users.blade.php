@extends('layouts.back')
@section('title', 'المستخدمون')
@section('panel_title', 'إدارة المنصة')
@section('menu')
  <a href="{{ route('admin.dashboard') }}">▦ نظرة عامة</a>
  <a href="{{ route('admin.properties') }}">⌂ الوحدات</a>
  <a href="{{ route('admin.bookings') }}">✓ الحجوزات</a>
  <a href="{{ route('admin.contracts') }}">✎ العقود والمدفوعات</a>
  <a href="{{ route('admin.reviews') }}">★ التقييمات</a>
  <a class="active" href="{{ route('admin.users') }}">☺ المستخدمون</a>
@endsection
@section('content')
<h1>المستخدمون</h1>
<div class="sub">إيقاف أي حساب يمنعه من الدخول مباشرة.</div>
<div class="panel">
  <table class="tbl">
    <thead><tr><th>الاسم</th><th>البريد</th><th>الموبايل</th><th>النوع</th><th>الحالة</th><th>إجراء</th></tr></thead>
    <tbody>
    @foreach($users as $user)
      <tr>
        <td>{{ $user->full_name }}</td>
        <td dir="ltr">{{ $user->email }}</td>
        <td dir="ltr">{{ $user->phone }}</td>
        <td>{{ role_label($user->roleCode()) }}</td>
        <td><span class="badge {{ $user->account_status === 'active' ? 'ok' : ($user->account_status === 'suspended' ? 'bad' : 'warn') }}">{{ account_status_label($user->account_status) }}</span></td>
        <td>
          @if($user->id !== auth()->id())
            <form method="POST" action="{{ route('admin.users.status', $user) }}" class="inline-field">@csrf
              <select name="status">
                @foreach(['active' => 'تنشيط', 'suspended' => 'إيقاف', 'pending' => 'قيد المراجعة', 'rejected' => 'رفض'] as $value => $label)
                  <option value="{{ $value }}" @selected($user->account_status === $value)>{{ $label }}</option>
                @endforeach
              </select>
              <button class="btn btn-outline btn-sm" type="submit">تحديث</button>
            </form>
          @endif
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
</div>
@endsection
