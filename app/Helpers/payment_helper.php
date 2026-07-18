<?php

if (! function_exists('payment_method_label')) {
    function payment_method_label(?string $method): string
    {
        return match ($method) {
            'bank_transfer'      => 'Transfer Bank',
            'gopay'              => 'GoPay',
            'shopeepay'          => 'ShopeePay',
            'qris'               => 'QRIS',
            'credit_card'        => 'Kartu Kredit',
            'cstore'             => 'Convenience Store',
            'echannel'           => 'Mandiri Bill',
            'akulaku'            => 'Akulaku',
            'danamon_online'     => 'Danamon Online',
            'bri_epay'           => 'BRI E-Pay',
            'bca_klikpay'        => 'BCA KlikPay',
            'bca_klikbca'        => 'KlikBCA',
            'cimb_clicks'        => 'CIMB Clicks',
            'permata_va'         => 'Permata VA',
            'midtrans'           => '-',
            'transfer_bank'      => 'Transfer Bank',
            'e_wallet'           => 'E-Wallet',
            ''                   => '-',
            default              => $method ?? '-',
        };
    }
}

if (! function_exists('payment_status_label')) {
    function payment_status_label(?string $status): string
    {
        return match ($status) {
            'pending'  => 'Pending',
            'waiting'  => 'Menunggu Verifikasi',
            'verified' => 'Diverifikasi',
            'rejected' => 'Ditolak',
            default    => $status ?? '-',
        };
    }
}

if (! function_exists('midtrans_status_label')) {
    function midtrans_status_label(?string $status): string
    {
        return match ($status) {
            'settlement' => 'Settlement / Berhasil',
            'capture'    => 'Capture',
            'pending'    => 'Pending',
            'deny'       => 'Ditolak',
            'expire'     => 'Kedaluwarsa',
            'cancel'     => 'Dibatalkan',
            default      => $status ?? '-',
        };
    }
}
