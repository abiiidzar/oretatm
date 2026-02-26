<?php

use App\Models\Setting;

if (!function_exists('setting')) {
    function setting($key, $default = null)
    {
        return Setting::get($key, $default);
    }
}

if (!function_exists('format_currency')) {
    function format_currency($amount)
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}

if (!function_exists('format_date')) {
    function format_date($date, $format = 'd M Y')
    {
        if (!$date) return '-';
        return \Carbon\Carbon::parse($date)->format($format);
    }
}

if (!function_exists('get_status_badge')) {
    function get_status_badge($status)
    {
        $badges = [
            'pending' => '<span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs">Pending</span>',
            'disetujui' => '<span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Disetujui</span>',
            'ditolak' => '<span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs">Ditolak</span>',
            'akan_datang' => '<span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">Akan Datang</span>',
            'berlangsung' => '<span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Berlangsung</span>',
            'selesai' => '<span class="px-2 py-1 bg-gray-100 text-gray-800 rounded-full text-xs">Selesai</span>',
        ];

        return $badges[$status] ?? $status;
    }
}
