<?php

return [
    // Menu sidebar admin. Grup tanpa 'label' tampil tanpa judul.
    // Item dengan 'route' => null tampil nonaktif ("Segera"); isi 'route' (dan 'params') saat CMS-nya sudah dibuat.
    // 'active' adalah pola URL (request()->is) supaya satu route bisa dipakai beberapa menu.
    'menu' => [
        [
            'items' => [
                ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'dashboard', 'active' => 'dashboard'],
            ],
        ],
        [
            'label' => 'Pengaturan Website',
            'items' => [
                ['label' => 'Navbar', 'icon' => 'bars-3', 'route' => 'admin.settings.index', 'params' => ['page' => 'navbar'], 'active' => 'admin/navbar*'],
                ['label' => 'Halaman Beranda', 'icon' => 'rectangle-stack', 'route' => 'admin.settings.index', 'params' => ['page' => 'home'], 'active' => 'admin/home*'],
                ['label' => 'Halaman Tentang Kami', 'icon' => 'information-circle', 'route' => 'admin.settings.index', 'params' => ['page' => 'about'], 'active' => 'admin/about*'],
                ['label' => 'Halaman Layanan', 'icon' => 'squares-2x2', 'route' => 'admin.settings.index', 'params' => ['page' => 'services'], 'active' => 'admin/services*'],
                ['label' => 'Halaman Galeri', 'icon' => 'photo', 'route' => 'admin.settings.index', 'params' => ['page' => 'gallery'], 'active' => 'admin/gallery*'],
                ['label' => 'Halaman Kontak', 'icon' => 'phone', 'route' => 'admin.settings.index', 'params' => ['page' => 'contact'], 'active' => 'admin/contact*'],
                ['label' => 'Footer', 'icon' => 'document-text', 'route' => 'admin.settings.index', 'params' => ['page' => 'footer'], 'active' => 'admin/footer*'],
            ],
        ],
        [
            'label' => 'Data & Transaksi',
            'items' => [
                ['label' => 'Pesan Masuk', 'icon' => 'envelope', 'route' => 'admin.inquiries.index', 'active' => 'admin/inquiries*', 'badge' => 'inquiries'],
                ['label' => 'Data Layanan', 'icon' => 'rectangle-stack', 'route' => 'admin.sectors.index', 'active' => 'admin/sectors*'],
                ['label' => 'Data Galeri', 'icon' => 'photo', 'route' => 'admin.galleries.index', 'active' => 'admin/galleries*'],
                ['label' => 'Riwayat Aktivitas', 'icon' => 'clock', 'route' => 'admin.activities.index', 'active' => 'admin/activities*'],
            ],
        ],
    ],

    'account' => [
        'name' => env('ADMIN_NAME'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    'log_retention_days' => 1,
    'dashboard_recent_inquiries_limit' => 10,
];
