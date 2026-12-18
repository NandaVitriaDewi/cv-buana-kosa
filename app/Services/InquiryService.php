<?php

namespace App\Services;

use App\Models\Inquiry;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class InquiryService
{
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return Inquiry::latest()->latest('id')->paginate($perPage);
    }

    public function latest(int $limit = 5): Collection
    {
        return Inquiry::latest()->latest('id')->limit($limit)->get();
    }

    public function store(array $data): Inquiry
    {
        return Inquiry::create($data);
    }

    public function countUnread(): int
    {
        return Inquiry::unread()->count();
    }

    public function count(): int
    {
        return Inquiry::count();
    }

    public function markAsRead(Inquiry $inquiry): void
    {
        if ($inquiry->read_at === null) {
            $inquiry->update(['read_at' => now()]);
        }
    }

    public function delete(Inquiry $inquiry): void
    {
        $inquiry->delete();
    }
}
