<?php

namespace App\Services;

use App\Helpers\TextHelper;
use App\Helpers\UploadHelper;
use App\Models\Inquiry;
use App\Models\Setting;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class SettingService
{
    private const CACHE_KEY = 'settings';

    public function page(string $page): ?array
    {
        return config("site.pages.{$page}");
    }

    public function hasSection(string $page, string $section): bool
    {
        return config("site.pages.{$page}.sections.{$section}") !== null;
    }

    public function definition(string $page, string $section): array
    {
        return [
            'page_label' => config("site.pages.{$page}.label"),
            'page_title' => config("site.pages.{$page}.title", 'Halaman '.config("site.pages.{$page}.label")),
            'label' => config("site.pages.{$page}.sections.{$section}.label"),
            'description' => config("site.pages.{$page}.sections.{$section}.description"),
            'url' => url(config("site.pages.{$page}.path")),
        ];
    }

    public function content(string $page): array
    {
        $content = [];

        foreach (array_keys(config("site.pages.{$page}.sections", [])) as $section) {
            $content[$section] = $this->section($page, $section);
        }

        return $content;
    }

    public function navbar(): array
    {
        $brand = $this->section('navbar', 'brand');
        $labels = $this->section('navbar', 'menu');

        $menu = collect($this->fields('navbar', 'menu'))
            ->map(fn (array $definition, string $field): array => ['label' => $labels[$field] ?? '', 'path' => $definition['path']])
            ->values()
            ->all();

        return [
            'logo' => $brand['logo'] ?? null,
            'name' => $brand['name'] ?? '',
            'tagline' => $brand['tagline'] ?? '',
            'menu' => $menu,
        ];
    }

    public function company(): array
    {
        $office = $this->section('footer', 'office');

        return [
            'name' => $this->section('navbar', 'brand')['name'] ?? '',
            'address' => $office['address'] ?? '',
            'phone' => $office['phone'] ?? '',
            'email' => $office['email'] ?? '',
            'hours' => $office['hours'] ?? '',
            'hours_note' => $office['hours_note'] ?? '',
            'whatsapp' => TextHelper::normalizeWhatsapp($office['whatsapp'] ?? ''),
        ];
    }

    public function footer(): array
    {
        $profile = $this->section('footer', 'profile');
        $navigation = $this->section('footer', 'navigation');
        $office = $this->section('footer', 'office');
        $bottom = $this->section('footer', 'bottom');
        $company = $this->company();

        $links = collect($this->fields('footer', 'navigation'))
            ->filter(fn (array $definition): bool => isset($definition['path']))
            ->map(fn (array $definition, string $field): array => ['label' => (string) ($navigation[$field] ?? ''), 'path' => $definition['path']])
            ->filter(fn (array $link): bool => $link['label'] !== '')
            ->values()
            ->all();

        return [
            'logo' => $profile['logo'] ?? null,
            'name' => $company['name'],
            'tagline' => $profile['tagline'] ?? '',
            'description' => $profile['description'] ?? '',
            'badges' => $this->footerBadges($profile),
            'navigation_title' => $navigation['title'] ?? 'Navigasi',
            'navigation' => $links,
            'office_title' => $office['title'] ?? 'Kantor',
            'address' => $company['address'],
            'phone' => $company['phone'],
            'email' => $company['email'],
            'hours' => $company['hours'],
            'hours_note' => $company['hours_note'],
            'copyright' => $this->footerCopyright($bottom, $company['name']),
        ];
    }

    private function footerBadges(array $profile): array
    {
        return array_values(array_filter([
            $profile['badge_1'] ?? null,
            $profile['badge_2'] ?? null,
        ]));
    }

    private function footerCopyright(array $bottom, string $companyName): string
    {
        return str_replace(
            ['{tahun}', '{nama}'],
            [(string) now()->year, $companyName],
            $bottom['copyright'] ?? '© {tahun} {nama}'
        );
    }

    public function serviceDetail(string $serviceTitle): array
    {
        $detail = $this->section('services', 'detail');
        $company = $this->company();
        $replace = ['{layanan}' => $serviceTitle, '{nama}' => $company['name']];

        return [
            ...$detail,
            'benefits_kicker' => strtr($detail['benefits_kicker'], $replace),
            'benefits_title' => strtr($detail['benefits_title'], $replace),
            'benefits' => collect(range(1, 4))->map(fn (int $number): array => [
                'title' => $detail['benefit_'.$number.'_title'],
                'description' => $detail['benefit_'.$number.'_description'],
            ])->all(),
            'whatsapp_url' => 'https://wa.me/'.$company['whatsapp'].'?text='.rawurlencode(strtr($detail['whatsapp_message'], $replace)),
        ];
    }

    public function inquiryWhatsappUrl(Inquiry $inquiry): string
    {
        $company = $this->company();

        $message = strtr($this->section('contact', 'form')['wa_template'], [
            '{perusahaan}' => $company['name'],
            '{nama}' => $inquiry->name,
            '{email}' => $inquiry->email,
            '{telepon}' => $inquiry->phone,
            '{subjek}' => $inquiry->subject,
            '{pesan}' => Str::limit($inquiry->message, 500),
        ]);

        return 'https://wa.me/'.$company['whatsapp'].'?text='.rawurlencode($message);
    }

    public function section(string $page, string $section): array
    {
        $stored = $this->all();
        $values = [];

        foreach ($this->fields($page, $section) as $field => $definition) {
            $value = $stored[$this->key($page, $section, $field)] ?? null;
            $default = $definition['default'] ?? null;

            $values[$field] = ($definition['type'] ?? 'text') === 'image'
                ? asset($value ? 'storage/'.$value : ($default ?? ''))
                : ($value ?? $default ?? '');
        }

        return $values;
    }

    public function tabs(string $page): array
    {
        return collect(config("site.pages.{$page}.sections", []))
            ->map(fn (array $section, string $key): array => [
                'label' => Str::before($section['label'], ' ('),
                'icon' => config("site.section_icons.{$key}", 'document-text'),
            ])
            ->all();
    }

    public function cards(string $page, string $section): array
    {
        $values = $this->section($page, $section);
        $fields = collect($this->fields($page, $section))
            ->map(fn (array $definition, string $field): array => [...$definition, 'name' => $field, 'value' => $values[$field]])
            ->values();

        return $this->buildCards($fields);
    }

    private function buildCards(Collection $fields): array
    {
        $cards = [];

        foreach ($this->runs($fields) as $run) {
            $items = collect($run['fields']);

            if ($run['group'] !== '') {
                $cards[] = $this->card($run['group'], $items);

                continue;
            }

            [$images, $texts] = $items->partition(fn (array $field): bool => $field['type'] === 'image');

            if ($texts->isNotEmpty()) {
                $cards[] = $this->card('Teks', $texts);
            }

            if ($images->isNotEmpty()) {
                $cards[] = $this->card('Foto', $images);
            }
        }

        return $cards;
    }

    private function runs(Collection $fields): array
    {
        $runs = [];

        foreach ($fields as $field) {
            $group = $field['group'] ?? '';
            $last = array_key_last($runs);

            if ($last !== null && $runs[$last]['group'] === $group) {
                $runs[$last]['fields'][] = $field;
            } else {
                $runs[] = ['group' => $group, 'fields' => [$field]];
            }
        }

        return $runs;
    }

    private function card(string $title, Collection $fields): array
    {
        $onlyImages = $fields->every(fn (array $field): bool => $field['type'] === 'image');

        return [
            'title' => $title,
            'icon' => $onlyImages ? 'photo' : 'pencil-square',
            'columns' => $onlyImages && $fields->count() > 1 ? 2 : 1,
            'fields' => $fields->values()->all(),
        ];
    }

    public function update(string $page, string $section, array $data, array $files = []): void
    {
        $stored = $this->all();
        $newPaths = $this->storeImages($page, $section, $files);

        try {
            DB::transaction(fn () => $this->saveSection($page, $section, $data, $newPaths));
        } catch (Throwable $e) {
            array_map([UploadHelper::class, 'delete'], $newPaths);
            throw $e;
        }

        Cache::forget(self::CACHE_KEY);

        foreach (array_keys($newPaths) as $field) {
            UploadHelper::delete($stored[$this->key($page, $section, $field)] ?? null);
        }
    }

    public function reset(string $page, string $section): void
    {
        $prefix = "{$page}.{$section}.";
        $fields = $this->fields($page, $section);
        $rows = Setting::where('key', 'like', $prefix.'%')->get();

        DB::transaction(fn () => $rows->each(fn (Setting $row) => $row->delete()));

        Cache::forget(self::CACHE_KEY);

        foreach ($rows as $row) {
            $field = substr($row->key, strlen($prefix));

            if (($fields[$field]['type'] ?? null) === 'image') {
                UploadHelper::delete($row->value);
            }
        }
    }

    private function storeImages(string $page, string $section, array $files): array
    {
        $paths = [];

        foreach ($this->fields($page, $section) as $field => $definition) {
            if ($definition['type'] === 'image' && isset($files[$field])) {
                $paths[$field] = UploadHelper::store($files[$field], 'settings');
            }
        }

        return $paths;
    }

    private function saveSection(string $page, string $section, array $data, array $newPaths): void
    {
        $current = $this->section($page, $section);

        foreach ($this->fields($page, $section) as $field => $definition) {
            $key = $this->key($page, $section, $field);

            if ($definition['type'] === 'image') {
                if (isset($newPaths[$field])) {
                    Setting::updateOrCreate(['key' => $key], ['value' => $newPaths[$field]]);
                }

                continue;
            }

            $value = str_replace("\r\n", "\n", (string) ($data[$field] ?? ''));

            if ($value !== (string) $current[$field]) {
                Setting::updateOrCreate(['key' => $key], ['value' => $value]);
            }
        }
    }

    private function fields(string $page, string $section): array
    {
        return config("site.pages.{$page}.sections.{$section}.fields", []);
    }

    private function key(string $page, string $section, string $field): string
    {
        return "{$page}.{$section}.{$field}";
    }

    private function all(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, fn (): array => Setting::pluck('value', 'key')->all());
    }
}
