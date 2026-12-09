@extends('layouts.back')
@section('title', 'مهام المعاينة')
@section('panel_title', 'فريق المعاينة')
@section('panel_sub', 'مهام الفحص الميداني')
@section('menu')
  <a class="active" href="{{ route('inspector.dashboard') }}">⌕ مهام المعاينة</a>
  <a href="{{ route('profile.edit') }}">☺ ملفي</a>
@endsection
@section('content')
<h1>مهام المعاينة</h1>
<div class="sub">افحص الوحدة ميدانيًا، ثم سجّل درجة الفحص والتقرير.</div>
<div class="stat-row">
  <div class="stat-card"><small>مهام مفتوحة</small><b>{{ ar_num($stats['open']) }}</b></div>
  <div class="stat-card"><small>مهام مكتملة</small><b>{{ ar_num($stats['done']) }}</b></div>
  <div class="stat-card"><small>مسندة إليّ</small><b>{{ ar_num($stats['mine']) }}</b></div>
</div>
<div class="panel">
  <h2>قائمة المهام</h2>
  @if($tasks->isEmpty())
    <p class="muted-sm">لا توجد مهام معاينة حالية.</p>
  @else
    <table class="tbl">
      <thead><tr><th>الوحدة</th><th>المنطقة</th><th>الموعد</th><th>الحالة</th><th></th></tr></thead>
      <tbody>
      @foreach($tasks as $task)
        <tr>
          <td>{{ $task->property->title }}</td>
          <td>{{ $task->property->area }}، {{ $task->property->governorate }}</td>
          <td>{{ $task->inspection_date ? ar_date($task->inspection_date) : 'لم يحدد' }}</td>
          <td><span class="badge {{ $task->inspection_status === 'completed' ? 'ok' : 'warn' }}">{{ inspection_status_label($task->inspection_status) }}</span></td>
          <td><a class="btn btn-outline btn-sm" href="{{ route('inspector.show', $task) }}">فتح المهمة</a></td>
        </tr>
      @endforeach
      </tbody>
    </table>
  @endif
</div>
@endsection
