<?php

use Illuminate\Support\Carbon;

if (! function_exists('ar_num')) {
    /** أرقام عربية كما في التصميم: ٢٬٤٠٠ */
    function ar_num($value, int $decimals = 0): string
    {
        if ($value === null || $value === '') {
            return '';
        }
        $formatted = number_format((float) $value, $decimals, '.', ',');
        if ($decimals > 0) {
            $formatted = rtrim(rtrim($formatted, '0'), '.');
        }
        $formatted = str_replace([',', '.'], ['٬', '٫'], $formatted);

        return str_replace(
            ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'],
            $formatted
        );
    }
}

if (! function_exists('ar_date')) {
    function ar_date($date): string
    {
        if (! $date) {
            return '—';
        }
        $d = $date instanceof Carbon ? $date : Carbon::parse($date);

        return ar_num($d->day).' '.$d->locale('ar')->translatedFormat('F').' '.ar_num($d->year);
    }
}

if (! function_exists('role_label')) {
    function role_label(?string $code): string
    {
        return [
            'renter' => 'باحث عن سكن',
            'owner' => 'مالك وحدة',
            'inspector' => 'فريق المعاينة',
            'admin' => 'إدارة المنصة',
        ][$code] ?? (string) $code;
    }
}

if (! function_exists('property_status_label')) {
    function property_status_label(?string $status): string
    {
        return [
            'draft' => 'مسودة',
            'pending_review' => 'قيد مراجعة الإدارة',
            'published' => 'معتمد وموثق',
            'reserved' => 'محجوز',
            'rented' => 'مؤجر',
            'rejected' => 'مرفوض',
            'archived' => 'مؤرشف',
        ][$status] ?? (string) $status;
    }
}

if (! function_exists('booking_status_label')) {
    function booking_status_label(?string $status): string
    {
        return [
            'requested' => 'بانتظار موافقة المالك',
            'owner_approved' => 'موافقة المالك — بانتظار الإدارة',
            'confirmed' => 'حجز مؤكد',
            'rejected' => 'مرفوض',
            'cancelled' => 'ملغي',
            'completed' => 'منتهي',
        ][$status] ?? (string) $status;
    }
}

if (! function_exists('inspection_status_label')) {
    function inspection_status_label(?string $status): string
    {
        return [
            'requested' => 'مهمة جديدة',
            'scheduled' => 'تم تحديد الموعد',
            'in_progress' => 'جاري المعاينة',
            'completed' => 'اكتملت المعاينة',
            'cancelled' => 'ملغاة',
        ][$status] ?? (string) $status;
    }
}

if (! function_exists('audience_label')) {
    function audience_label(?string $audience): string
    {
        return [
            'students' => 'طلاب',
            'female_students' => 'طالبات',
            'all' => 'الكل',
        ][$audience] ?? (string) $audience;
    }
}

if (! function_exists('property_type_label')) {
    function property_type_label(?string $type): string
    {
        return [
            'apartment' => 'شقة',
            'room' => 'غرفة',
            'studio' => 'استوديو',
            'other' => 'أخرى',
        ][$type] ?? (string) $type;
    }
}

if (! function_exists('contract_status_label')) {
    function contract_status_label(?string $status): string
    {
        return [
            'draft' => 'مسودة',
            'pending_signature' => 'بانتظار التوقيع',
            'active' => 'ساري',
            'ended' => 'منتهي',
            'cancelled' => 'ملغي',
        ][$status] ?? (string) $status;
    }
}

if (! function_exists('payment_status_label')) {
    function payment_status_label(?string $status): string
    {
        return [
            'due' => 'مستحق',
            'paid' => 'مدفوع',
            'overdue' => 'متأخر',
            'refunded' => 'مسترد',
        ][$status] ?? (string) $status;
    }
}
