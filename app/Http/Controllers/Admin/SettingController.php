<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSettingRequest;
use App\Services\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class SettingController extends Controller
{
    public function __construct(private SettingService $settingService) {}

    // Menu halaman membuka tab (section) pertamanya
    public function index(string $page): RedirectResponse
    {
        $sections = array_keys($this->settingService->page($page)['sections'] ?? []);

        abort_if($sections === [], 404);

        return redirect()->route('admin.settings.edit', [$page, $sections[0]]);
    }

    public function edit(string $page, string $section): View
    {
        abort_unless($this->settingService->hasSection($page, $section), 404);

        return view('admin.settings.edit', [
            'page' => $page,
            'section' => $section,
            'definition' => $this->settingService->definition($page, $section),
            'tabs' => $this->settingService->tabs($page),
            'cards' => $this->settingService->cards($page, $section),
        ]);
    }

    public function update(UpdateSettingRequest $request, string $page, string $section): RedirectResponse
    {
        abort_unless($this->settingService->hasSection($page, $section), 404);

        try {
            $this->settingService->update($page, $section, $request->validated(), $request->allFiles());
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Gagal menyimpan perubahan.');
        }

        return redirect()->route('admin.settings.edit', [$page, $section])
            ->with('success', 'Perubahan berhasil disimpan.');
    }

    public function reset(string $page, string $section): RedirectResponse
    {
        abort_unless($this->settingService->hasSection($page, $section), 404);

        try {
            $this->settingService->reset($page, $section);
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Gagal mengembalikan ke bawaan.');
        }

        return redirect()->route('admin.settings.edit', [$page, $section])
            ->with('success', 'Isi bagian ini dikembalikan ke bawaan.');
    }
}
