<?php

namespace App\Services;

use App\Helpers\UploadHelper;
use App\Models\Gallery;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Throwable;

class GalleryService
{
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return Gallery::latest()->paginate($perPage);
    }

    public function latest(int $limit = 5): Collection
    {
        return Gallery::latest()->latest('id')->limit($limit)->get();
    }

    public function count(): int
    {
        return Gallery::count();
    }

    public function all(): Collection
    {
        return Gallery::latest()->latest('id')->get();
    }

    public function paginatePublic(int $perPage = 12): LengthAwarePaginator
    {
        return Gallery::latest()->latest('id')->paginate($perPage);
    }

    public function store(array $data, UploadedFile $image): Gallery
    {
        $path = UploadHelper::store($image, 'galleries');

        try {
            return Gallery::create([...$data, 'image' => $path]);
        } catch (Throwable $e) {
            UploadHelper::delete($path);
            throw $e;
        }
    }

    public function update(Gallery $gallery, array $data, ?UploadedFile $image = null): Gallery
    {
        $oldPath = $gallery->image;
        $newPath = $image ? UploadHelper::store($image, 'galleries') : null;

        try {
            $gallery->update($newPath ? [...$data, 'image' => $newPath] : $data);
        } catch (Throwable $e) {
            UploadHelper::delete($newPath);
            throw $e;
        }

        if ($newPath) {
            UploadHelper::delete($oldPath);
        }

        return $gallery;
    }

    public function delete(Gallery $gallery): void
    {
        $gallery->delete();
        UploadHelper::delete($gallery->image);
    }
}
