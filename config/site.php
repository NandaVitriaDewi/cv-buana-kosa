<?php

// Daftar konten halaman yang bisa diedit dari admin. Satu halaman publik = satu menu di admin,
// satu section = satu halaman edit. Nilai "default" dipakai selama admin belum mengubahnya.
// Tipe field: text, textarea, image. Field text/textarea wajib diisi kecuali 'required' => false.
// Foto bawaan (default) berupa path di folder public/. Tulis *kata* di judul untuk mewarnai kata tersebut.

$markerHint = 'Tulis *kata* untuk memberi warna pada kata tersebut.';

// ---------- Beranda ----------

$features = [
    ['Pengadaan Resmi', 'Bermitra dengan distributor terkemuka & bergaransi resmi.'],
    ['Legalitas & Pajak', 'Berbadan hukum CV sah dengan dukungan faktur pajak.'],
    ['Pengiriman Cepat', 'Distribusi tepat waktu untuk area Bali dan sekitarnya.'],
    ['Layanan Satu Pintu', 'Konsultasi kebutuhan B2B untuk instansi & perkantoran.'],
];

$qualities = [
    ['Legalitas Sah & Pajak', 'Berbadan hukum resmi dengan kelengkapan dokumen perpajakan yang transparan.'],
    ['Jaminan Produk Resmi', 'Bermitra langsung dengan distributor terkemuka untuk memastikan keaslian barang.'],
    ['Pengiriman Tepat Waktu', 'Distribusi terencana untuk menjamin kelancaran operasional instansi di Bali.'],
    ['Layanan Satu Pintu', 'Solusi dan konsultasi fleksibel yang disesuaikan dengan kebutuhan korporat Anda.'],
];

$stats = [
    ['10+', 'Sektor Industri Terlayani'],
    ['5+ Tahun', 'Pengalaman Operasional'],
    ['100%', 'Legal & Standar Pajak'],
];

$featureFields = [];
foreach ($features as $index => [$title, $description]) {
    $number = $index + 1;
    $featureFields["item_{$number}_title"] = ['label' => 'Judul', 'type' => 'text', 'default' => $title, 'group' => "Keunggulan {$number}"];
    $featureFields["item_{$number}_description"] = ['label' => 'Keterangan', 'type' => 'textarea', 'default' => $description, 'group' => "Keunggulan {$number}"];
}

$qualityFields = [
    'label' => ['label' => 'Teks Kecil di Atas Judul', 'type' => 'text', 'default' => 'Standar Kualitas'],
    'title_blue' => ['label' => 'Judul (bagian biru)', 'type' => 'text', 'default' => 'Standar Mutu'],
    'title_orange' => ['label' => 'Judul (bagian oranye)', 'type' => 'text', 'default' => 'Pengadaan Modern'],
    'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'default' => 'Komitmen konsisten CV. Buana Kosa dalam menjaga kualitas produk, ketepatan waktu, dan kepercayaan mitra bisnis di Bali.'],
];
foreach ($qualities as $index => [$title, $description]) {
    $number = $index + 1;
    $qualityFields["item_{$number}_title"] = ['label' => 'Judul', 'type' => 'text', 'default' => $title, 'group' => "Kartu {$number}"];
    $qualityFields["item_{$number}_description"] = ['label' => 'Keterangan', 'type' => 'textarea', 'default' => $description, 'group' => "Kartu {$number}"];
}

$statFields = [];
foreach ($stats as $index => [$value, $label]) {
    $number = $index + 1;
    $statFields["item_{$number}_value"] = ['label' => 'Angka', 'type' => 'text', 'default' => $value, 'max' => 30, 'group' => "Statistik {$number}"];
    $statFields["item_{$number}_label"] = ['label' => 'Keterangan', 'type' => 'text', 'default' => $label, 'group' => "Statistik {$number}"];
}

$homeAboutFields = [
    'label' => ['label' => 'Teks Kecil di Atas Judul', 'type' => 'text', 'default' => 'Tentang Kami'],
    'heading' => ['label' => 'Judul', 'type' => 'textarea', 'default' => '*Solusi Pengadaan* & Layanan Bisnis Terpercaya *di Bali*', 'hint' => $markerHint],
    'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'default' => 'CV. Buana Kosa adalah mitra pengadaan dan sewa terpercaya di Bali. Kami menghadirkan solusi operasional bisnis yang cepat, legal, dan efisien untuk perkantoran serta instansi'],
];
$points = ['Pengadaan Sesuai Standar KBLI & Resmi', 'Fleksibilitas Layanan Sewa & Perawatan', 'Transparansi Harga & Dokumen Pajak Sah', 'Jangkauan Luas di Wilayah Bali & Sekitarnya'];
foreach ($points as $index => $point) {
    $homeAboutFields['point_'.($index + 1)] = ['label' => 'Poin '.($index + 1), 'type' => 'text', 'default' => $point, 'group' => 'Daftar Poin'];
}
$homeAboutFields['button'] = ['label' => 'Teks Tombol', 'type' => 'text', 'default' => 'Profil Lengkap', 'max' => 40, 'group' => 'Tombol'];
foreach ([1, 2, 3, 4] as $number) {
    $homeAboutFields["image_{$number}"] = ['label' => "Foto {$number}", 'type' => 'image', 'default' => "images/home-about-{$number}.jpg", 'group' => 'Foto Kolase', 'hint' => 'Disarankan foto dengan objek di tengah, maksimal 2 MB.'];
}

// ---------- Tentang Kami ----------

$missions = [
    ['Standar Kualitas Tinggi', 'Menghadirkan perangkat keras, permesinan, dan pasokan operasional berstandar mutu tinggi yang sesuai dengan spesifikasi dan kebutuhan instansi mitra.'],
    ['Pelayanan Prima & Adaptif', 'Memberikan layanan pengadaan yang cepat, transparan, dan berorientasi pada fleksibilitas serta kepuasan jangka panjang klien.'],
    ['Integritas & Ketepatan Waktu', 'Membangun kemitraan strategis yang kokoh dengan menjunjung tinggi prinsip profesionalisme, akuntabilitas, dan ketepatan pengiriman.'],
    ['Solusi Komprehensif Lintas Sektor', 'Menyediakan ragam pasokan menyeluruh di 6 bidang layanan utama untuk mendukung kelancaran operasional sektor pemerintah, BUMN, maupun swasta.'],
];

$missionFields = [
    'label' => ['label' => 'Teks Kecil di Atas Judul', 'type' => 'text', 'default' => 'MISI KAMI'],
    'title' => ['label' => 'Judul', 'type' => 'text', 'default' => 'Komitmen Layanan & Pengadaan'],
];
foreach ($missions as $index => [$title, $description]) {
    $number = $index + 1;
    $missionFields["item_{$number}_title"] = ['label' => 'Judul', 'type' => 'text', 'default' => $title, 'group' => "Misi {$number}"];
    $missionFields["item_{$number}_description"] = ['label' => 'Keterangan', 'type' => 'textarea', 'default' => $description, 'group' => "Misi {$number}"];
}

// ---------- Footer ----------

$footerServices = ['Komputer & Piranti Lunak', 'Mesin & Furnitur Kantor', 'Telekomunikasi & Elektronik', 'Audio Visual & Fotografi', 'Listrik & Penerangan', 'Kesehatan, Lab & Umum'];

$footerServiceFields = [
    'title' => ['label' => 'Judul Kolom', 'type' => 'text', 'default' => 'Bidang Layanan', 'max' => 40],
];
foreach ($footerServices as $index => $service) {
    $footerServiceFields['item_'.($index + 1)] = ['label' => 'Bidang '.($index + 1), 'type' => 'text', 'default' => $service, 'required' => false, 'group' => 'Daftar Bidang'];
}

$footerNavFields = [
    'title' => ['label' => 'Judul Kolom', 'type' => 'text', 'default' => 'Navigasi', 'max' => 40],
];
foreach ([['home', 'Beranda', '/'], ['about', 'Tentang Kami', '/tentang-kami'], ['services', 'Layanan', '/layanan'], ['gallery', 'Galeri', '/galeri'], ['contact', 'Kontak', '/kontak']] as [$key, $label, $path]) {
    $footerNavFields["label_{$key}"] = ['label' => "Link {$label}", 'type' => 'text', 'default' => $label, 'required' => false, 'max' => 30, 'path' => $path, 'group' => 'Daftar Link'];
}

// ---------- Halaman detail layanan ----------

$benefits = [
    ['Legalitas Sah & Pajak', 'Berbadan hukum resmi dengan kelengkapan dokumen perpajakan yang transparan.'],
    ['Jaminan Produk Resmi', 'Bermitra langsung dengan distributor terkemuka untuk memastikan keaslian barang.'],
    ['Pengiriman Tepat Waktu', 'Distribusi terencana untuk menjamin kelancaran operasional instansi di Bali.'],
    ['Layanan Satu Pintu', 'Solusi dan konsultasi fleksibel yang disesuaikan dengan kebutuhan korporat Anda.'],
];

// Urutan field = urutan tampil di halaman (atas ke bawah)
$detailFields = [
    'breadcrumb' => ['label' => 'Teks Badge', 'type' => 'text', 'default' => 'Beranda > Layanan', 'required' => false, 'group' => 'Bagian Atas', 'hint' => 'Badge di atas judul hero. Boleh dikosongkan.'],
    'benefits_kicker' => ['label' => 'Teks Kecil di Atas Judul', 'type' => 'text', 'default' => 'Mengapa Memilih {nama}', 'max' => 60, 'group' => 'Kartu Utama', 'hint' => '{nama} diganti nama perusahaan dari menu Navbar, dan {layanan} diganti nama layanan yang dibuka.'],
    'benefits_title' => ['label' => 'Judul', 'type' => 'text', 'default' => 'Lebih dari Sekadar {layanan}', 'max' => 80, 'group' => 'Kartu Utama', 'hint' => 'Deskripsi di bawah judul diambil dari kolom Deskripsi di menu Data Layanan.'],
    'scope_title' => ['label' => 'Judul Daftar Cakupan', 'type' => 'text', 'default' => 'Cakupan KBLI', 'max' => 40, 'group' => 'Kartu Utama', 'hint' => 'Daftarnya diisi per layanan di menu Data Layanan, kolom Cakupan KBLI. Bagian ini tersembunyi kalau kolomnya kosong.'],
    'quote_button' => ['label' => 'Teks Tombol WhatsApp', 'type' => 'text', 'default' => 'Tanya via WhatsApp', 'max' => 40, 'group' => 'Tombol WhatsApp'],
    'whatsapp_message' => ['label' => 'Isi Pesan WhatsApp Otomatis', 'type' => 'textarea', 'default' => 'Halo {nama}, saya ingin meminta penawaran untuk {layanan}.', 'group' => 'Tombol WhatsApp', 'hint' => 'Pesan yang sudah terisi saat pengunjung membuka WhatsApp. {layanan} dan {nama} diganti otomatis.'],
];
foreach ($benefits as $index => [$title, $description]) {
    $number = $index + 1;
    $detailFields["benefit_{$number}_title"] = ['label' => 'Judul', 'type' => 'text', 'default' => $title, 'group' => "Keunggulan {$number}"];
    $detailFields["benefit_{$number}_description"] = ['label' => 'Keterangan', 'type' => 'textarea', 'default' => $description, 'group' => "Keunggulan {$number}"];
}
$detailFields += [
    'related_title' => ['label' => 'Judul Bagian', 'type' => 'text', 'default' => 'Layanan Lainnya', 'group' => 'Layanan Lainnya', 'hint' => 'Tiga layanan lain ditampilkan otomatis. Bagian ini tersembunyi kalau belum ada layanan lain.'],
    'related_link' => ['label' => 'Tulisan Link ke Semua Layanan', 'type' => 'text', 'default' => 'Lihat Semua Layanan', 'max' => 40, 'group' => 'Layanan Lainnya'],
];

return [
    'pages' => [
        'home' => [
            'label' => 'Beranda',
            'path' => '/',
            'sections' => [
                'hero' => [
                    'label' => 'Hero (Bagian Paling Atas)',
                    'description' => 'Judul besar, deskripsi, dua tombol, dan foto latar.',
                    'fields' => [
                        'badge' => ['label' => 'Teks Badge', 'type' => 'text', 'default' => 'Penyedia Pengadaan Terpercaya di Bali', 'required' => false, 'hint' => 'Boleh dikosongkan untuk menyembunyikan badge.'],
                        'title' => ['label' => 'Judul Utama', 'type' => 'textarea', 'default' => '*Solusi Utama* Untuk Kebutuhan Bisnis Anda', 'hint' => $markerHint],
                        'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'default' => 'Penyedia pengadaan terpercaya sejak 2020 di Bali untuk sektor perkantoran, IT, maritim, elektronika, tekstil, dan industri pengolahan'],
                        'button_services' => ['label' => 'Teks Tombol Pertama (ke halaman Layanan)', 'type' => 'text', 'default' => 'Eksplor Layanan', 'max' => 40],
                        'button_contact' => ['label' => 'Teks Tombol Kedua (ke halaman Kontak)', 'type' => 'text', 'default' => 'Hubungi Tim Kami', 'max' => 40],
                        'image' => ['label' => 'Foto Latar', 'type' => 'image', 'default' => 'images/home-bg.jpg', 'hint' => 'Foto lebar, maksimal 2 MB.'],
                    ],
                ],
                'features' => [
                    'label' => 'Keunggulan (Empat Kartu)',
                    'description' => 'Empat poin keunggulan di kartu putih di bawah hero.',
                    'fields' => $featureFields,
                ],
                'about' => [
                    'label' => 'Tentang Kami',
                    'description' => 'Judul, deskripsi, daftar poin, tombol, dan empat foto kolase.',
                    'fields' => $homeAboutFields,
                ],
                'solutions' => [
                    'label' => 'Cakupan Bisnis (Slider Layanan)',
                    'description' => 'Judul dan latar bagian slider. Kartu layanannya diambil dari menu Layanan.',
                    'fields' => [
                        'label' => ['label' => 'Teks Kecil di Atas Judul', 'type' => 'text', 'default' => 'Cakupan Bisnis'],
                        'title' => ['label' => 'Judul', 'type' => 'text', 'default' => '*{jumlah} Solusi Pengadaan* Komprehensif', 'hint' => $markerHint.' {jumlah} diganti otomatis dengan jumlah layanan aktif.'],
                        'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'default' => 'Setiap bidang usaha didukung oleh rantai pasok resmi distributor terkemuka, memastikan keaslian spesifikasi, ketersediaan suku cadang, dan garansi purna jual.'],
                        'image' => ['label' => 'Foto Latar', 'type' => 'image', 'default' => 'images/home-solutions-bg.jpg', 'hint' => 'Foto lebar, maksimal 2 MB.'],
                    ],
                ],
                'quality' => [
                    'label' => 'Standar Mutu (Empat Kartu)',
                    'description' => 'Judul, deskripsi, dan empat kartu standar kualitas.',
                    'fields' => $qualityFields,
                ],
                'stats' => [
                    'label' => 'Statistik (Pita Navy)',
                    'description' => 'Tiga angka pencapaian perusahaan.',
                    'fields' => $statFields,
                ],
                'gallery' => [
                    'label' => 'Galeri Kegiatan',
                    'description' => 'Judul dan deskripsi bagian galeri. Fotonya diambil dari menu Galeri.',
                    'fields' => [
                        'label' => ['label' => 'Teks Kecil di Atas Judul', 'type' => 'text', 'default' => 'Galeri Kegiatan'],
                        'title' => ['label' => 'Judul', 'type' => 'text', 'default' => 'Galeri Produk & *Solusi Pengadaan*', 'hint' => $markerHint],
                        'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'default' => 'Dokumentasi pasokan perangkat komputer, penataan furniture kantor, permesinan administrasi, instalasi listrik, serta solusi audio visual yang telah kami suplai ke berbagai mitra di Bali.'],
                        'link' => ['label' => 'Teks Link ke Halaman Galeri', 'type' => 'text', 'default' => 'Selengkapnya', 'max' => 40],
                    ],
                ],
                'cta' => [
                    'label' => 'Panel Ajakan (Bagian Paling Bawah)',
                    'description' => 'Panel foto dengan judul, deskripsi, dan satu tombol ke halaman Kontak.',
                    'fields' => [
                        'label' => ['label' => 'Teks Kecil di Atas Panel', 'type' => 'text', 'default' => 'Hubungi Kami'],
                        'title' => ['label' => 'Judul', 'type' => 'textarea', 'default' => 'Wujudkan Kebutuhan Pengadaan Bisnis Anda Bersama Kami'],
                        'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'default' => 'Sampaikan detail kebutuhan instansi atau perusahaan Anda, dan tim ahli kami akan merancang solusi pengadaan terbaik yang efisien dan tepat waktu di Bali'],
                        'button' => ['label' => 'Teks Tombol', 'type' => 'text', 'default' => 'Konsultasi Sekarang', 'max' => 40],
                        'image' => ['label' => 'Foto Latar', 'type' => 'image', 'default' => 'images/home-cta-bg.jpg', 'hint' => 'Maksimal 2 MB.'],
                    ],
                ],
            ],
        ],

        'about' => [
            'label' => 'Tentang Kami',
            'path' => '/tentang-kami',
            'sections' => [
                'hero' => [
                    'label' => 'Hero (Bagian Paling Atas)',
                    'description' => 'Badge, judul, deskripsi, dan foto latar di bagian atas halaman.',
                    'fields' => [
                        'badge' => ['label' => 'Teks Badge', 'type' => 'text', 'default' => 'Profil Perusahaan', 'required' => false, 'hint' => 'Boleh dikosongkan untuk menyembunyikan badge.'],
                        'title' => ['label' => 'Judul Utama', 'type' => 'textarea', 'default' => '*Mengenal* CV. Buana Kosa', 'hint' => $markerHint],
                        'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'default' => 'Perusahaan penyedia dan pengadaan B2B/B2G terpercaya yang berdiri pada tahun 2020 di Jimbaran, Bali. Berkomitmen menjadi mitra pengadaan yang tangguh, profesional, dan berintegritas di berbagai sektor utama.'],
                        'image' => ['label' => 'Foto Latar', 'type' => 'image', 'default' => 'images/about-bg.jpg', 'hint' => 'Foto lebar, maksimal 2 MB.'],
                    ],
                ],
                'mission' => [
                    'label' => 'Misi Kami (Empat Poin)',
                    'description' => 'Kartu Misi di sisi kiri: judul dan empat poin bernomor.',
                    'fields' => $missionFields,
                ],
                'vision' => [
                    'label' => 'Visi Kami',
                    'description' => 'Kartu Visi di sisi kanan: judul, deskripsi, dan foto.',
                    'fields' => [
                        'label' => ['label' => 'Teks Kecil di Atas Foto', 'type' => 'text', 'default' => 'VISI KAMI'],
                        'title' => ['label' => 'Judul', 'type' => 'text', 'default' => 'Mitra Pengadaan B2B Terdepan & Terpercaya'],
                        'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'default' => 'Menjadi perusahaan penyedia dan mitra pengadaan barang/jasa B2B terdepan yang terpercaya, profesional, serta diandalkan oleh instansi pemerintah maupun swasta, khususnya di wilayah Bali.'],
                        'image' => ['label' => 'Foto', 'type' => 'image', 'default' => 'images/about-vision.jpg', 'hint' => 'Maksimal 2 MB.'],
                    ],
                ],
                'history' => [
                    'label' => 'Sejarah & Dedikasi',
                    'description' => 'Foto, judul, dan dua paragraf sejarah perusahaan.',
                    'fields' => [
                        'label' => ['label' => 'Teks Kecil di Atas Judul', 'type' => 'text', 'default' => 'TENTANG KAMI'],
                        'heading' => ['label' => 'Judul', 'type' => 'text', 'default' => 'Sejarah & *Dedikasi*', 'hint' => $markerHint],
                        'paragraph_1' => ['label' => 'Paragraf Pertama', 'type' => 'textarea', 'default' => 'Berdiri di Jimbaran, Bali pada tahun 2020, CV. Buana Kosa hadir untuk menjawab kebutuhan pengadaan barang dan jasa berstandar tinggi bagi sektor instansi, BUMN, dan swasta.'],
                        'paragraph_2' => ['label' => 'Paragraf Kedua', 'type' => 'textarea', 'default' => 'Berbekal komitmen terhadap kualitas dan ketepatan waktu, kami berkembang menjadi mitra tepercaya dalam 6 bidang utama mulai dari perangkat IT, permesinan, hingga perlengkapan kesehatan dan laboratorium untuk mendampingi efisiensi operasional di Bali dan nasional.'],
                        'image' => ['label' => 'Foto', 'type' => 'image', 'default' => 'images/about-history.jpg', 'hint' => 'Maksimal 2 MB.'],
                    ],
                ],
                'cta' => [
                    'label' => 'Banner Ajakan (Bagian Bawah)',
                    'description' => 'Banner foto dengan judul, deskripsi, dan satu tombol ke halaman Kontak.',
                    'fields' => [
                        'title' => ['label' => 'Judul', 'type' => 'textarea', 'default' => 'Siap Menjadi Mitra Pengadaan Bisnis Anda?'],
                        'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'default' => 'Mari berkolaborasi untuk mendukung efisiensi operasional dan kebutuhan pengadaan perusahaan Anda.'],
                        'button' => ['label' => 'Teks Tombol', 'type' => 'text', 'default' => 'Hubungi Tim Kami', 'max' => 40],
                        'image' => ['label' => 'Foto Latar', 'type' => 'image', 'default' => 'images/cta-bg.jpg', 'hint' => 'Maksimal 2 MB.'],
                    ],
                ],
            ],
        ],

        'services' => [
            'label' => 'Layanan',
            'path' => '/layanan',
            'sections' => [
                'hero' => [
                    'label' => 'Hero (Bagian Paling Atas)',
                    'description' => 'Badge, judul, deskripsi, dan foto latar di bagian atas halaman Layanan.',
                    'fields' => [
                        'badge' => ['label' => 'Teks Badge', 'type' => 'text', 'default' => 'Solusi Bisnis & Pengadaan', 'required' => false, 'hint' => 'Boleh dikosongkan untuk menyembunyikan badge.'],
                        'title' => ['label' => 'Judul Utama', 'type' => 'textarea', 'default' => '*Mitra* Pengadaan Terintegrasi Untuk *Sektor* Publik & Korporat', 'hint' => $markerHint],
                        'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'default' => 'Menghadirkan solusi pengadaan barang berskala besar yang efisien, transparan, dan akuntabel untuk instansi pemerintah, BUMN, maupun swasta.'],
                        'image' => ['label' => 'Foto Latar', 'type' => 'image', 'default' => 'images/services-bg.jpg', 'hint' => 'Foto lebar, maksimal 2 MB.'],
                    ],
                ],
                'intro' => [
                    'label' => 'Daftar Layanan',
                    'description' => 'Judul dan keterangan di atas kartu-kartu layanan. Kartu layanannya sendiri diambil dari menu Data Layanan.',
                    'fields' => [
                        'title' => ['label' => 'Judul', 'type' => 'text', 'default' => 'Daftar Sektor Pengadaan Komersial'],
                        'description' => ['label' => 'Keterangan', 'type' => 'textarea', 'default' => 'Pilih sektor di bawah ini untuk melihat rincian spesifikasi barang dan cakupan pengadaan.'],
                        'link_label' => ['label' => 'Tulisan Link di Setiap Kartu', 'type' => 'text', 'default' => 'Rincian & Spesifikasi', 'max' => 40],
                        'empty_text' => ['label' => 'Tulisan Saat Belum Ada Layanan', 'type' => 'text', 'default' => 'Belum ada layanan yang ditampilkan.'],
                    ],
                ],
                'cta' => [
                    'label' => 'Panel Ajakan (Bagian Bawah)',
                    'description' => 'Panel foto dengan judul, deskripsi, dan satu tombol ke halaman Kontak.',
                    'fields' => [
                        'label' => ['label' => 'Teks Kecil di Atas Panel', 'type' => 'text', 'default' => 'Hubungi Kami'],
                        'title' => ['label' => 'Judul', 'type' => 'textarea', 'default' => 'Wujudkan Kebutuhan Pengadaan Bisnis Anda Bersama Kami'],
                        'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'default' => 'Sampaikan detail kebutuhan instansi atau perusahaan Anda, dan tim ahli kami akan merancang solusi pengadaan terbaik yang efisien dan tepat waktu di Bali'],
                        'button' => ['label' => 'Teks Tombol', 'type' => 'text', 'default' => 'Konsultasi Sekarang', 'max' => 40],
                        'image' => ['label' => 'Foto Latar', 'type' => 'image', 'default' => 'images/home-cta-bg.jpg', 'hint' => 'Maksimal 2 MB.'],
                    ],
                ],
                'detail' => [
                    'label' => 'Halaman Detail Layanan',
                    'description' => 'Teks tetap di halaman detail tiap layanan (yang dibuka dari tombol di kartu). Judul dan isi tiap layanan diatur dari menu Data Layanan.',
                    'fields' => $detailFields,
                ],
            ],
        ],

        'gallery' => [
            'label' => 'Galeri',
            'path' => '/galeri',
            'sections' => [
                'hero' => [
                    'label' => 'Hero (Bagian Paling Atas)',
                    'description' => 'Badge, judul, deskripsi, dan foto latar di bagian atas halaman Galeri.',
                    'fields' => [
                        'badge' => ['label' => 'Teks Badge', 'type' => 'text', 'default' => 'Solusi Bisnis & Pengadaan', 'required' => false, 'hint' => 'Boleh dikosongkan untuk menyembunyikan badge.'],
                        'title' => ['label' => 'Judul Utama', 'type' => 'textarea', 'default' => '*Dokumentasi* Proyek Pengadaan', 'hint' => $markerHint],
                        'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'default' => 'Galeri aktivitas, portofolio pengadaan barang, serta komitmen pelayanan nyata CV. Buana Kosa dalam mendukung berbagai mitra instansi, BUMN, dan swasta.'],
                        'image' => ['label' => 'Foto Latar', 'type' => 'image', 'default' => 'images/header-bg.jpg', 'hint' => 'Foto lebar, maksimal 2 MB.'],
                    ],
                ],
                'intro' => [
                    'label' => 'Galeri Foto',
                    'description' => 'Judul dan keterangan di atas kumpulan foto. Fotonya sendiri diambil dari menu Data Galeri.',
                    'fields' => [
                        'title' => ['label' => 'Judul', 'type' => 'text', 'default' => 'Galeri Produk & Solusi Pengadaan'],
                        'description' => ['label' => 'Keterangan', 'type' => 'textarea', 'default' => 'Dokumentasi pasokan perangkat komputer, penataan furniture kantor, permesinan administrasi, instalasi listrik, serta solusi audio visual yang telah kami suplai ke berbagai mitra di Bali.'],
                        'empty_text' => ['label' => 'Tulisan Saat Belum Ada Foto', 'type' => 'text', 'default' => 'Belum ada dokumentasi.'],
                    ],
                ],
                'cta' => [
                    'label' => 'Banner Ajakan (Bagian Bawah)',
                    'description' => 'Banner foto dengan judul, deskripsi, dan satu tombol ke halaman Kontak.',
                    'fields' => [
                        'title' => ['label' => 'Judul', 'type' => 'textarea', 'default' => 'Siap Menjadi Mitra Pengadaan Bisnis Anda?'],
                        'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'default' => 'Mari berkolaborasi untuk mendukung efisiensi operasional dan kebutuhan pengadaan perusahaan Anda.'],
                        'button' => ['label' => 'Teks Tombol', 'type' => 'text', 'default' => 'Hubungi Tim Kami', 'max' => 40],
                        'image' => ['label' => 'Foto Latar', 'type' => 'image', 'default' => 'images/cta-bg.jpg', 'hint' => 'Maksimal 2 MB.'],
                    ],
                ],
            ],
        ],

        'contact' => [
            'label' => 'Kontak',
            'path' => '/kontak',
            'sections' => [
                'hero' => [
                    'label' => 'Hero (Bagian Paling Atas)',
                    'description' => 'Badge, judul, deskripsi, dan foto latar di bagian atas halaman Kontak.',
                    'fields' => [
                        'badge' => ['label' => 'Teks Badge', 'type' => 'text', 'default' => 'Hubungi Kami', 'required' => false, 'hint' => 'Boleh dikosongkan untuk menyembunyikan badge.'],
                        'title' => ['label' => 'Judul Utama', 'type' => 'textarea', 'default' => '*Mari Berkolaborasi* Untuk Kebutuhan Pengadaan Anda', 'hint' => $markerHint],
                        'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'default' => 'Tim profesional CV. Buana Kosa siap mendiskusikan kebutuhan pengadaan barang instansi maupun perusahaan Anda.'],
                        'image' => ['label' => 'Foto Latar', 'type' => 'image', 'default' => 'images/contact-bg.jpg', 'hint' => 'Foto lebar, maksimal 2 MB.'],
                    ],
                ],
                'info' => [
                    'label' => 'Informasi Kontak',
                    'description' => 'Judul, label kartu kontak, dan foto peta. Alamat, telepon, email, dan jam kerja diatur di menu Footer, tab Kantor Pusat.',
                    'fields' => [
                        'title' => ['label' => 'Judul', 'type' => 'text', 'default' => 'Informasi Kontak & Jam Kerja'],
                        'description' => ['label' => 'Keterangan', 'type' => 'textarea', 'default' => 'Silakan menghubungi kami melalui saluran resmi atau kunjungi kantor operasional kami di Jimbaran, Badung.'],
                        'label_address' => ['label' => 'Label Alamat', 'type' => 'text', 'default' => 'Alamat Kantor', 'max' => 40, 'group' => 'Label Kartu'],
                        'label_phone' => ['label' => 'Label Telepon', 'type' => 'text', 'default' => 'Telepon & WhatsApp', 'max' => 40, 'group' => 'Label Kartu'],
                        'chat_button' => ['label' => 'Teks Tombol WhatsApp', 'type' => 'text', 'default' => 'CHAT', 'max' => 20, 'group' => 'Label Kartu'],
                        'label_email' => ['label' => 'Label Email', 'type' => 'text', 'default' => 'Email', 'max' => 40, 'group' => 'Label Kartu'],
                        'label_hours' => ['label' => 'Label Jam Pelayanan', 'type' => 'text', 'default' => 'Jam Pelayanan', 'max' => 40, 'group' => 'Label Kartu'],
                        'map_label' => ['label' => 'Tulisan di Atas Peta', 'type' => 'text', 'default' => 'Buka di Maps', 'max' => 30, 'group' => 'Peta'],
                        'map_image' => ['label' => 'Foto Peta', 'type' => 'image', 'default' => 'images/map.jpg', 'group' => 'Peta', 'hint' => 'Gambar peta (tangkapan layar Google Maps). Klik peta di website membuka Google Maps sesuai alamat kantor. Maksimal 2 MB.'],
                    ],
                ],
                'form' => [
                    'label' => 'Formulir Penawaran',
                    'description' => 'Teks di kartu formulir. Kolom isian (nama, email, telepon, subjek, rincian kebutuhan) tetap karena sesuai data yang disimpan ke Pesan Masuk.',
                    'fields' => [
                        'kicker' => ['label' => 'Teks Kecil di Atas Judul', 'type' => 'text', 'default' => 'FORMULIR PENAWARAN & PERTANYAAN'],
                        'title' => ['label' => 'Judul', 'type' => 'text', 'default' => 'Kirimkan Pesan atau Permintaan Harga'],
                        'description' => ['label' => 'Keterangan', 'type' => 'textarea', 'default' => 'Lengkapi rincian di bawah ini. Tim representatif kami akan meninjau dan merespon kembali secara tertulis.'],
                        'button' => ['label' => 'Teks Tombol Kirim', 'type' => 'text', 'default' => 'Kirim Permintaan Penawaran', 'max' => 50],
                        'note' => ['label' => 'Catatan di Bawah Tombol', 'type' => 'textarea', 'default' => 'Data yang Anda sampaikan dilindungi kerahasiaannya dan hanya digunakan untuk keperluan kalkulasi penawaran.'],
                        'success_message' => ['label' => 'Pesan Setelah Formulir Terkirim', 'type' => 'textarea', 'default' => 'Terima kasih! Pesan Anda sudah kami terima dan akan segera kami tanggapi.'],
                        'wa_template' => ['label' => 'Isi Pesan WhatsApp', 'type' => 'textarea', 'max' => 1000, 'default' => "Halo {perusahaan}, saya {nama}.\n\nSubjek: {subjek}\nEmail: {email}\nTelepon: {telepon}\n\nRincian kebutuhan:\n{pesan}", 'group' => 'Lanjut ke WhatsApp', 'hint' => 'Pesan yang sudah terisi saat WhatsApp terbuka. Penanda yang diganti otomatis: {perusahaan}, {nama}, {email}, {telepon}, {subjek}, dan {pesan} (rincian kebutuhan, dipotong 500 karakter).'],
                        'wa_title' => ['label' => 'Judul', 'type' => 'text', 'default' => 'Pesan Anda sudah kami terima', 'group' => 'Lanjut ke WhatsApp'],
                        'wa_description' => ['label' => 'Keterangan', 'type' => 'textarea', 'default' => 'Supaya lebih cepat ditanggapi, kirim juga ringkasan pesan Anda lewat WhatsApp kami.', 'group' => 'Lanjut ke WhatsApp', 'hint' => 'Kotak ini muncul setelah formulir terkirim. Nomor tujuan WhatsApp diatur di menu Footer, tab Kantor Pusat.'],
                        'wa_button' => ['label' => 'Teks Tombol WhatsApp', 'type' => 'text', 'default' => 'Kirim via WhatsApp', 'max' => 40, 'group' => 'Lanjut ke WhatsApp'],
                        'wa_skip' => ['label' => 'Teks Tombol Tutup', 'type' => 'text', 'default' => 'Nanti saja', 'max' => 30, 'group' => 'Lanjut ke WhatsApp'],

                    ],
                ],
                'cta' => [
                    'label' => 'Banner Ajakan (Bagian Bawah)',
                    'description' => 'Banner foto dengan judul, deskripsi, dan satu tombol (kembali ke bagian formulir).',
                    'fields' => [
                        'title' => ['label' => 'Judul', 'type' => 'textarea', 'default' => 'Siap Menjadi Mitra Pengadaan Bisnis Anda?'],
                        'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'default' => 'Mari berkolaborasi untuk mendukung efisiensi operasional dan kebutuhan pengadaan perusahaan Anda.'],
                        'button' => ['label' => 'Teks Tombol', 'type' => 'text', 'default' => 'Hubungi Tim Kami', 'max' => 40],
                        'image' => ['label' => 'Foto Latar', 'type' => 'image', 'default' => 'images/cta-bg.jpg', 'hint' => 'Maksimal 2 MB.'],
                    ],
                ],
            ],
        ],

        'footer' => [
            'label' => 'Footer',
            'title' => 'Footer',
            'path' => '/',
            'sections' => [
                'profile' => [
                    'label' => 'Profil Perusahaan',
                    'description' => 'Logo, tagline, paragraf profil, dan dua lencana di kolom kiri footer. Nama perusahaan diambil dari menu Navbar.',
                    'fields' => [
                        'logo' => ['label' => 'Logo Footer', 'type' => 'image', 'default' => 'images/logo.png', 'group' => 'Logo', 'hint' => 'Unggah untuk mengganti. Tombol Kembalikan ke Bawaan mengembalikan logo awal. Maksimal 2 MB.'],
                        'tagline' => ['label' => 'Tagline', 'type' => 'text', 'default' => 'Jimbaran, Badung, Bali Est.2020', 'required' => false, 'group' => 'Teks Profil', 'hint' => 'Boleh dikosongkan.'],
                        'description' => ['label' => 'Paragraf Profil', 'type' => 'textarea', 'default' => 'Perusahaan penyedia dan perdagangan besar terpercaya yang berkomitmen menghadirkan pasokan perangkat keras berstandar tinggi untuk kebutuhan instansi pemerintah, BUMN, maupun swasta.', 'group' => 'Teks Profil'],
                        'badge_1' => ['label' => 'Lencana Pertama', 'type' => 'text', 'default' => 'TERVERIFIKASI', 'required' => false, 'max' => 40, 'group' => 'Lencana', 'hint' => 'Boleh dikosongkan untuk menyembunyikan lencana.'],
                        'badge_2' => ['label' => 'Lencana Kedua', 'type' => 'text', 'default' => 'PENGADAAN & LOGISTIK', 'required' => false, 'max' => 40, 'group' => 'Lencana'],
                    ],
                ],
                'navigation' => [
                    'label' => 'Navigasi',
                    'description' => 'Tulisan link di kolom navigasi footer. Alamat tiap halaman tetap, hanya tulisannya yang bisa diganti. Kosongkan satu baris untuk menyembunyikannya.',
                    'fields' => $footerNavFields,
                ],
                'office' => [
                    'label' => 'Kantor Pusat',
                    'description' => 'Alamat dan kontak perusahaan. Dipakai di footer, halaman Kontak, dan tombol WhatsApp di halaman layanan.',
                    'fields' => [
                        'title' => ['label' => 'Judul Kolom', 'type' => 'text', 'default' => 'Kantor Pusat', 'max' => 40],
                        'address' => ['label' => 'Alamat', 'type' => 'textarea', 'default' => 'Jl. Nuansa Udayana Utara IV No. 7, Jimbaran, Kuta Selatan, Badung, Bali', 'group' => 'Kontak'],
                        'phone' => ['label' => 'Nomor Telepon', 'type' => 'text', 'default' => '085100821243', 'max' => 30, 'group' => 'Kontak', 'rules' => ['regex:/^[0-9+\-\s()]{8,30}$/']],
                        'whatsapp' => ['label' => 'Nomor WhatsApp', 'type' => 'text', 'default' => '6285100821243', 'max' => 30, 'group' => 'Kontak', 'rules' => ['regex:/^[0-9+\-\s()]{8,30}$/'], 'hint' => 'Boleh ditulis 0851... atau 62851..., otomatis diubah ke format link WhatsApp.'],
                        'email' => ['label' => 'Email', 'type' => 'text', 'default' => 'bali.buana.kosa@gmail.com', 'group' => 'Kontak', 'rules' => ['email']],
                        'hours' => ['label' => 'Jam Kerja', 'type' => 'text', 'default' => 'Senin – Sabtu: 08.00 – 17.00 WITA', 'group' => 'Jam Pelayanan'],
                        'hours_note' => ['label' => 'Catatan Jam Kerja', 'type' => 'text', 'default' => 'Minggu & Hari Libur Nasional Tutup', 'required' => false, 'group' => 'Jam Pelayanan', 'hint' => 'Boleh dikosongkan.'],
                    ],
                ],
                'bottom' => [
                    'label' => 'Baris Bawah',
                    'description' => 'Teks hak cipta di pita gelap paling bawah halaman.',
                    'fields' => [
                        'copyright' => ['label' => 'Teks Hak Cipta', 'type' => 'text', 'default' => '© {tahun} {nama} Hak cipta dilindungi undang-undang.', 'hint' => '{tahun} diganti otomatis dengan tahun berjalan, dan {nama} dengan nama perusahaan dari menu Navbar.'],
                    ],
                ],
            ],
        ],

        'navbar' => [
            'label' => 'Navbar',
            'title' => 'Navbar',
            'path' => '/',
            'sections' => [
                'brand' => [
                    'label' => 'Identitas (Logo & Nama)',
                    'description' => 'Logo, nama perusahaan, dan tagline di pojok kiri atas setiap halaman website.',
                    'fields' => [
                        'name' => ['label' => 'Nama Perusahaan', 'type' => 'text', 'default' => 'CV. Buana Kosa', 'max' => 60],
                        'tagline' => ['label' => 'Tagline', 'type' => 'text', 'default' => 'Jimbaran, Badung, Bali Est.2020', 'required' => false, 'hint' => 'Teks kecil di bawah nama. Boleh dikosongkan.'],
                        'logo' => ['label' => 'Logo', 'type' => 'image', 'default' => 'images/logo.png', 'hint' => 'Disarankan PNG transparan, tinggi minimal 106px, maksimal 2 MB.'],
                    ],
                ],
                'menu' => [
                    'label' => 'Menu Navigasi',
                    'description' => 'Tulisan menu di bagian atas website. Alamat tiap halaman tetap, hanya tulisannya yang bisa diganti.',
                    'fields' => [
                        'label_home' => ['label' => 'Menu Beranda', 'type' => 'text', 'default' => 'Beranda', 'max' => 30, 'path' => '/'],
                        'label_about' => ['label' => 'Menu Tentang Kami', 'type' => 'text', 'default' => 'Tentang Kami', 'max' => 30, 'path' => '/tentang-kami'],
                        'label_services' => ['label' => 'Menu Layanan', 'type' => 'text', 'default' => 'Layanan', 'max' => 30, 'path' => '/layanan'],
                        'label_gallery' => ['label' => 'Menu Galeri', 'type' => 'text', 'default' => 'Galeri', 'max' => 30, 'path' => '/galeri'],
                        'label_contact' => ['label' => 'Menu Kontak', 'type' => 'text', 'default' => 'Kontak', 'max' => 30, 'path' => '/kontak'],
                    ],
                ],
            ],
        ],

        'section_icons' => [
            'hero' => 'photo',
            'features' => 'shield-check',
            'about' => 'information-circle',
            'solutions' => 'squares-2x2',
            'quality' => 'check-badge',
            'stats' => 'check-circle',
            'gallery' => 'rectangle-stack',
            'cta' => 'paper-airplane',
            'mission' => 'check-circle',
            'vision' => 'globe-alt',
            'brand' => 'photo',
            'menu' => 'bars-3',
            'profile' => 'information-circle',
            'navigation' => 'globe-alt',
            'office' => 'map-pin',
            'bottom' => 'document-text',
            'intro' => 'pencil-square',
            'info' => 'map-pin',
            'form' => 'envelope',
            'detail' => 'document-text',
            'history' => 'clock',
        ],
    ],
];
