@extends('layouts.back')
@section('title', 'التقييمات')
@section('panel_title', 'إدارة المنصة')
@section('menu')
  <a href="{{ route('admin.dashboard') }}">▦ نظرة عامة</a>
  <a href="{{ route('admin.properties') }}">⌂ الوحدات</a>
  <a href="{{ route('admin.bookings') }}">✓ الحجوزات</a>
  <a href="{{ route('admin.contracts') }}">✎ العقود والمدفوعات</a>
  <a class="active" href="{{ route('admin.reviews') }}">★ التقييمات</a>
  <a href="{{ route('admin.users') }}">☺ المستخدمون</a>
  <a href="{{ route('admin.audit') }}">≡ سجل العمليات</a>
@endsection
@section('content')
<h1>التقييمات</h1>
<div class="sub">لا يظهر أي تقييم للطلاب قبل نشر الإدارة له.</div>
<div class="panel">
  <table class="tbl">
    <thead><tr><th>الوحدة</th><th>الطالب</th><th>التقييم</th><th>التعليق</th><th>الحالة</th><th>إجراء</th></tr></thead>
    <tbody>
    @foreach($reviews as $review)
      <tr>
        <td>{{ $review->property->title }}</td>
        <td>{{ $review->renter->full_name }}</td>
        <td>★ {{ ar_num($review->rating) }}</td>
        <td class="muted-sm">{{ $review->comment }}</td>
        <td><span class="badge {{ $review->review_status === 'published' ? 'ok' : ($review->review_status === 'rejected' ? 'bad' : 'warn') }}">{{ ['pending' => 'بانتظار المراجعة', 'published' => 'منشور', 'rejected' => 'مرفوض'][$review->review_status] }}</span></td>
        <td class="row-actions">
          @if($review->review_status !== 'published')
            <form method="POST" action="{{ route('admin.reviews.decision', $review) }}">@csrf<input type="hidden" name="decision" value="publish"><button class="btn btn-primary btn-sm" type="submit">نشر</button></form>
          @endif
          @if($review->review_status !== 'rejected')
            <form method="POST" action="{{ route('admin.reviews.decision', $review) }}">@csrf<input type="hidden" name="decision" value="reject"><button class="btn btn-ghost btn-sm" type="submit">رفض</button></form>
          @endif
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
</div>
@endsection
