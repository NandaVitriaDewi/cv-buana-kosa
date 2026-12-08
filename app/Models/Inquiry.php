<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'phone', 'subject', 'message', 'read_at'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }

    public function scopeUnread(Builder $query): void
    {
        $query->whereNull('read_at');
    }

    protected function whatsappNumber(): Attribute
    {
        // Nomor lokal 08xx diubah ke format internasional 628xx untuk link wa.me
        return Attribute::get(fn (): string => (string) preg_replace('/^0/', '62', (string) preg_replace('/\D/', '', $this->phone)));
    }
}
