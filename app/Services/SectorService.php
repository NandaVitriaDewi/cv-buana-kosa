<?php

namespace App\Services;

use App\Helpers\UploadHelper;
use App\Models\Sector;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Throwable;

class SectorService
{
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return Sector::ordered()->paginate($perPage);
    }

    public function paginateActive(int $perPage = 24): LengthAwarePaginator
    {
        return Sector::active()->ordered()->paginate($perPage);
    }

    public function featured(int $limit = 6): Collection
    {
        return Sector::active()->ordered()->limit($limit)->get();
    }

    public function related(Sector $sector, int $limit = 3): Collection
    {
        return Sector::active()->ordered()->whereKeyNot($sector->getKey())->limit($limit)->get();
    }

    public function findActiveBySlug(string $slug): Sector
    {
        return Sector::active()->where('slug', $slug)->firstOrFail();
    }

    public function count(): int
    {
        return Sector::count();
    }

    public function countActive(): int
    {
        return Sector::active()->count();
    }

    public function store(array $data, UploadedFile $image): Sector
    {
        $path = UploadHelper::store($image, 'sectors');

        try {
            return Sector::create([
                ...$data,
                'slug' => $this->uniqueSlug($data['title']),
                'image' => $path,
            ]);
        } catch (Throwable $e) {
            UploadHelper::delete($path); // bersihkan file yatim, lalu lempar ulang
            throw $e;
        }
    }

    public function update(Sector $sector, array $data, ?UploadedFile $image = null): Sector
    {
        $oldPath = $sector->image;
        $newPath = $image ? UploadHelper::store($image, 'sectors') : null;

        try {
            $sector->update($newPath ? [...$data, 'image' => $newPath] : $data);
        } catch (Throwable $e) {
            UploadHelper::delete($newPath);
            throw $e;
        }

        if ($newPath) {
            UploadHelper::delete($oldPath); // hapus file lama hanya setelah DB berhasil
        }

        return $sector;
    }

    public function delete(Sector $sector): void
    {
        $sector->delete();
        UploadHelper::delete($sector->image);
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title, '-', 'id');
        $slug = $base;
        $counter = 2;

        while (Sector::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
