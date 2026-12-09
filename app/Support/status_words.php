<?php

if (! function_exists('account_status_word')) {
    function account_status_word(?string $status): string
    {
        return [
            'pending' => 'قيد مراجعة الإدارة',
            'active' => 'نشط',
            'suspended' => 'موقوف',
            'rejected' => 'مرفوض',
        ][$status] ?? 'غير معروف';
    }
}

if (! function_exists('account_status_label')) {
    function account_status_label(?string $status): string
    {
        return account_status_word($status);
    }
}
