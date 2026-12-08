<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSectorRequest;
use App\Http\Requests\Admin\UpdateSectorRequest;
use App\Models\Sector;
use App\Services\SectorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class SectorController extends Controller
{
    public function __construct(private SectorService $sectorService) {}

    public function index(): View
    {
        return view('admin.sectors.index', [
            'sectors' => $this->sectorService->paginate(),
        ]);
    }

    public function create(): View
    {
        return view('admin.sectors.create');
    }

    public function store(StoreSectorRequest $request): RedirectResponse
    {
        try {
            $this->sectorService->store($request->safe()->except('image'), $request->file('image'));
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Gagal menyimpan layanan.');
        }

        return redirect()->route('admin.sectors.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Sector $sector): View
    {
        return view('admin.sectors.edit', ['sector' => $sector]);
    }

    public function update(UpdateSectorRequest $request, Sector $sector): RedirectResponse
    {
        try {
            $this->sectorService->update($sector, $request->safe()->except('image'), $request->file('image'));
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Gagal memperbarui layanan.');
        }

        return redirect()->route('admin.sectors.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Sector $sector): RedirectResponse
    {
        try {
            $this->sectorService->delete($sector);
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Gagal menghapus layanan.');
        }

        return redirect()->route('admin.sectors.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }
}
