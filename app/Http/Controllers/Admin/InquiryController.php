<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Services\InquiryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class InquiryController extends Controller
{
    public function __construct(private InquiryService $inquiryService) {}

    public function index(): View
    {
        return view('admin.inquiries.index', [
            'inquiries' => $this->inquiryService->paginate(),
        ]);
    }

    public function show(Inquiry $inquiry): View
    {
        try {
            $this->inquiryService->markAsRead($inquiry);
        } catch (Throwable $e) {
            report($e);
        }

        return view('admin.inquiries.show', ['inquiry' => $inquiry]);
    }

    public function destroy(Inquiry $inquiry): RedirectResponse
    {
        try {
            $this->inquiryService->delete($inquiry);
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Gagal menghapus pesan.');
        }

        return redirect()->route('admin.inquiries.index')
            ->with('success', 'Pesan berhasil dihapus.');
    }
}
