@extends('layouts.back')
@section('title', $property->exists ? 'تعديل وحدة' : 'إضافة وحدة')
@section('panel_title', 'وحداتي')
@section('menu')
  <a href="{{ route('owner.dashboard') }}">▦ وحداتي</a>
  <a class="active" href="{{ route('owner.properties.create') }}">＋ إضافة وحدة</a>
  <a href="{{ route('profile.edit') }}">☺ ملفي</a>
@endsection
@section('content')
<h1>{{ $property->exists ? 'تعديل بيانات الوحدة' : 'تسجيل وحدة جديدة' }}</h1>
<div class="sub">كل وحدة تُراجع من الإدارة وتُعاين ميدانيًا قبل ظهورها للطلاب.</div>
<div class="panel">
  <form method="POST" action="{{ $property->exists ? route('owner.properties.update', $property) : route('owner.properties.store') }}" class="form-grid">
    @csrf
    <div class="field full"><label for="title">عنوان الوحدة</label><input id="title" name="title" value="{{ old('title', $property->title) }}" placeholder="شقة طلابية بالقرب من جامعة المنصورة" required></div>
    <div class="field"><label for="property_type">نوع الوحدة</label>
      <select id="property_type" name="property_type">@foreach(['apartment'=>'شقة','room'=>'غرفة','studio'=>'استوديو','other'=>'أخرى'] as $value => $label)<option value="{{ $value }}" @selected(old('property_type', $property->property_type) === $value)>{{ $label }}</option>@endforeach</select>
    </div>
    <div class="field"><label for="audience">الفئة</label>
      <select id="audience" name="audience">@foreach(['students'=>'طلاب','female_students'=>'طالبات','all'=>'الكل'] as $value => $label)<option value="{{ $value }}" @selected(old('audience', $property->audience) === $value)>{{ $label }}</option>@endforeach</select>
    </div>
    <div class="field"><label for="governorate">المحافظة</label><input id="governorate" name="governorate" value="{{ old('governorate', $property->governorate) }}" placeholder="الدقهلية" required></div>
    <div class="field"><label for="area">المنطقة</label><input id="area" name="area" value="{{ old('area', $property->area) }}" placeholder="حي الجامعة" required></div>
    <div class="field full"><label for="address">العنوان التفصيلي</label><input id="address" name="address" value="{{ old('address', $property->address) }}" placeholder="شارع، رقم المبنى، الدور"></div>
    <div class="field"><label for="monthly_rent">الإيجار الشهري (ج.م)</label><input id="monthly_rent" name="monthly_rent" type="number" min="200" value="{{ old('monthly_rent', (int) $property->monthly_rent) }}" required></div>
    <div class="field"><label for="capacity">السعة (عدد الأفراد)</label><input id="capacity" name="capacity" type="number" min="1" max="20" value="{{ old('capacity', $property->capacity) }}" required></div>
    <div class="field"><label for="bedrooms">عدد الغرف</label><input id="bedrooms" name="bedrooms" type="number" min="1" max="20" value="{{ old('bedrooms', $property->bedrooms) }}" required></div>
    <div class="field"><label for="bathrooms">عدد الحمامات</label><input id="bathrooms" name="bathrooms" type="number" min="1" max="10" value="{{ old('bathrooms', $property->bathrooms) }}"></div>
    <div class="field"><label for="university_id">الجامعة القريبة</label>
      <select id="university_id" name="university_id"><option value="">غير محددة</option>@foreach($universities as $uni)<option value="{{ $uni->id }}" @selected((string) old('university_id', $property->university_id) === (string) $uni->id)>{{ $uni->name_ar }}</option>@endforeach</select>
    </div>
    <div class="field"><label for="services">الخدمات</label><input id="services" name="services" value="{{ old('services', $property->services) }}" placeholder="إنترنت، تكييف، مطبخ"></div>
    <div class="field full"><label for="description">وصف الوحدة</label><textarea id="description" name="description" rows="4">{{ old('description', $property->description) }}</textarea></div>
    <div class="full"><button class="btn btn-primary" type="submit">{{ $property->exists ? 'حفظ التعديلات' : 'إرسال الوحدة للمراجعة' }}</button></div>
  </form>
</div>
@endsection
