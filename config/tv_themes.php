<?php

/*
| DAFTAR TEMA TV (SATU TEMPAT)
| 1 tema = layout + warna + font.
| Key tema HARUS sama dengan key di Flutter (app_theme.dart).
*/

return [

    'default' => 'dark_emerald',

    'themes' => [

        'dark_emerald' => [
            'name'        => 'Hijau Masjid',
            'description' => 'Hijau klasik dengan jadwal sholat di sisi kiri.',
            'layout'      => 'sidebar_left',
            'font'        => 'Lateef',
            'preview'     => [
                'header'     => '#3F6F37',
                'background' => '#315C2D',
                'panel'      => '#3B6B35',
                'card'       => '#F4F4F4',
                'accent'     => '#C9B477',
            ],
        ],

        'navy_blue' => [
            'name'        => 'Biru Islami',
            'description' => 'Biru gelap yang tenang dengan jadwal sholat di sisi kiri.',
            'layout'      => 'sidebar_left',
            'font'        => 'Poppins',
            'preview'     => [
                'header'     => '#0F172A',
                'background' => '#020617',
                'panel'      => '#1E293B',
                'card'       => '#FFFFFF',
                'accent'     => '#38BDF8',
            ],
        ],

        'classic_gold' => [
            'name'        => 'Cokelat Emas Klasik',
            'description' => 'Cokelat dan emas dengan jadwal sholat di bagian bawah.',
            'layout'      => 'bottom_bar',
            'font'        => 'Amiri',
            'preview'     => [
                'header'     => '#451A03',
                'background' => '#292524',
                'panel'      => '#78350F',
                'card'       => '#FFFFFF',
                'accent'     => '#F59E0B',
            ],
        ],

        'jogokariyan_style' => [
            'name'        => 'Jogokariyan Overlay',
            'description' => 'Toska dengan poster layar penuh dan jadwal sholat di bawah.',
            'layout'      => 'bottom_bar',
            'font'        => 'Montserrat',
            'preview'     => [
                'header'     => '#042F2C',
                'background' => '#000000',
                'panel'      => '#0E504C',
                'card'       => '#104E4B',
                'accent'     => '#FFD700',
            ],
        ],

            'modern_gray' => [
            'name'        => 'Abu-abu Modern',
            'description' => 'Abu-abu modern dengan header putih, jam di tengah, dan jadwal sholat di sisi kiri.',
            'layout'      => 'sidebar_left',
            'font'        => 'Montserrat',
            'preview'     => [
                'header'     => '#FFFFFF',
                'background' => '#0F1115',
                'panel'      => '#2B2F36',
                'card'       => '#F3F4F6',
                'accent'     => '#9CA3AF',
            ],
        ],

    ],

];