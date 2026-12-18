<?php

namespace App\Helpers;

use Illuminate\Support\HtmlString;

class TextHelper
{
    // Mengubah *kata* menjadi <span class="..."> untuk memberi warna aksen.
    // Teks di-escape dulu, jadi aman dipakai untuk isi yang diketik admin.
    public static function highlight(string $text, string $class): HtmlString
    {
        return new HtmlString((string) preg_replace('/\*(.+?)\*/', '<span class="'.e($class).'">$1</span>', e($text)));
    }

    // Sapaan sesuai jam (zona waktu mengikuti config/app.php)
    public static function greeting(?int $hour = null): string
    {
        $hour ??= now()->hour;

        return match (true) {
            $hour >= 4 && $hour < 11 => 'Selamat pagi',
            $hour >= 11 && $hour < 15 => 'Selamat siang',
            $hour >= 15 && $hour < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };
    }

    public static function normalizeWhatsapp(?string $number): string
    {
        return (string) preg_replace('/^0/', '62', (string) preg_replace('/\D/', '', (string) $number));
    }
}
