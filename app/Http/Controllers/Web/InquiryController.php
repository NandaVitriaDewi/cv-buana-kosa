<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\StoreInquiryRequest;
use App\Services\InquiryService;
use App\Services\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class InquiryController extends Controller
{
    public function __construct(
        private InquiryService $inquiryService,
        private SettingService $settingService,
    ) {}

    public function create(): View
    {
        // $hero, $info, $form, $cta
        return view('web.inquiries.create', $this->settingService->content('contact'));
    }

    public function store(StoreInquiryRequest $request): RedirectResponse
    {
        try {
            $inquiry = $this->inquiryService->store($request->safe()->only(['name', 'email', 'phone', 'subject', 'message']));
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Pesan belum terkirim. Silakan coba lagi.');
        }

        // Data sudah tersimpan di CMS sebagai arsip; pengunjung langsung diarahkan ke WhatsApp dengan pesan yang sudah terisi
        return redirect()
            ->away($this->settingService->inquiryWhatsappUrl($inquiry))
            ->with('success', $this->settingService->section('contact', 'form')['success_message']);
    }
}
