@extends('layouts.back')
@section('title', 'التنبيهات')
@section('panel_title', 'التنبيهات')
@section('panel_sub', auth()->user()->full_name)
@section('menu')
  <a href="{{ auth()->user()->homeRoute() }}">▦ لوحتي</a>
  <a class="active" href="{{ route('notifications') }}">🔔 التنبيهات</a>
  <a href="{{ route('profile.edit') }}">☺ ملفي</a>
@endsection
@section('content')
<h1>التنبيهات</h1>
<div class="sub">{{ ar_num($unread) }} تنبيه غير مقروء من إجمالي {{ ar_num($items->count()) }}.</div>
<div class="panel">
  @if($items->isEmpty())
    <p class="muted-sm">لا توجد تنبيهات بعد.</p>
  @else
    @if($unread > 0)
      <form method="POST" action="{{ route('notifications.read') }}" style="margin-bottom:12px">@csrf<button class="btn btn-outline btn-sm" type="submit">تعليم الكل كمقروء</button></form>
    @endif
    <table class="tbl">
      <thead><tr><th>التنبيه</th><th>النص</th><th>التاريخ</th><th>الحالة</th></tr></thead>
      <tbody>
      @foreach($items as $item)
        <tr>
          <td>{{ $item->title }}</td>
          <td class="muted-sm">{{ $item->body }}</td>
          <td>{{ ar_date($item->created_at) }}</td>
          <td><span class="badge {{ $item->read_at ? '' : 'warn' }}">{{ $item->read_at ? 'مقروء' : 'جديد' }}</span></td>
        </tr>
      @endforeach
      </tbody>
    </table>
  @endif
</div>
@endsection
