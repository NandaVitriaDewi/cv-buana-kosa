<?php

namespace App\Models;

use App\Enums\ActivityAction;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Str;

class ActivityLog extends Model
{
    protected $fillable = ['user_id', 'action', 'subject_type', 'subject_id', 'subject_name', 'changes'];

    protected function casts(): array
    {
        return [
            'action' => ActivityAction::class,
            'changes' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    public static function record(ActivityAction $action, Model $subject, ?array $changes = null, ?int $userId = null): self
    {
        $name = method_exists($subject, 'activityLabel')
            ? $subject->activityLabel()
            : ($subject->title ?? $subject->name ?? null);

        return static::create([
            'user_id' => $userId ?? auth()->id(),
            'action' => $action,
            'subject_type' => $subject::class,
            'subject_id' => $subject->getKey(),
            'subject_name' => $name === null ? null : Str::limit((string) $name, 150),
            'changes' => $changes,
        ]);
    }

    protected function subjectLabel(): Attribute
    {
        return Attribute::get(fn (): string => match ($this->subject_type) {
            Gallery::class => 'Galeri',
            Sector::class => 'Layanan',
            Setting::class => 'Konten',
            User::class => 'Akun',
            default => class_basename($this->subject_type),
        });
    }

    protected function subjectDisplay(): Attribute
    {
        return Attribute::get(fn (): string => $this->subject_name
            ?? $this->subject?->title
            ?? $this->subject?->name
            ?? '#'.$this->subject_id);
    }

    protected function actionLabel(): Attribute
    {
        // Perubahan teks website: "Mengubah" / "Mengembalikan" terdengar lebih wajar daripada "Menambah" / "Menghapus"
        return Attribute::get(fn (): string => $this->subject_type === Setting::class
            ? ($this->action === ActivityAction::Deleted ? 'Mengembalikan' : 'Mengubah')
            : $this->action->label());
    }

    protected function headline(): Attribute
    {
        return Attribute::get(fn (): string => match ($this->action) {
            ActivityAction::Login => 'Masuk ke panel admin',
            ActivityAction::Logout => 'Keluar dari panel admin',
            default => $this->action_label.' '.$this->subject_label,
        });
    }

    protected function actorName(): Attribute
    {
        return Attribute::get(fn (): string => $this->user?->name
            ?? ($this->action->isAuth() ? $this->subject_name : null)
            ?? 'Sistem');
    }
}
