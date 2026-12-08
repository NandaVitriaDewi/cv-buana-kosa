<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Setting extends Model
{
    use LogsActivity;

    protected $fillable = ['key', 'value'];
    
    public function activityLabel(): string
    {
        [$page, $section, $field] = array_pad(explode('.', $this->key, 3), 3, '');

        return collect([
            config("site.pages.{$page}.label"),
            config("site.pages.{$page}.sections.{$section}.label"),
            config("site.pages.{$page}.sections.{$section}.fields.{$field}.group"),
            config("site.pages.{$page}.sections.{$section}.fields.{$field}.label"),
        ])
            ->filter()
            ->map(fn (string $label): string => Str::before($label, ' ('))
            ->implode(' › ');
    }
}