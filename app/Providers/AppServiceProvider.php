<?php

namespace App\Providers;

use App\Enums\ActivityAction;
use App\Models\ActivityLog;
use App\Services\InquiryService;
use App\Services\SeoService;
use App\Services\SettingService;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->registerViewComposers();
        $this->registerAuthActivityLogs();
    }

    private function registerViewComposers(): void
    {
        // Component tidak boleh query sendiri, jadi datanya dikirim dari sini lewat Service.

        // Angka lencana di sidebar admin (pesan belum dibaca)
        View::composer('components.admin.sidebar', function ($view): void {
            $view->with('badges', ['inquiries' => app(InquiryService::class)->countUnread()]);
        });

        // Logo, nama, tagline, dan menu navbar website (dari CMS menu Navbar)
        View::composer('components.web.navbar', function ($view): void {
            $view->with('navbar', app(SettingService::class)->navbar());
        });

        // Footer website (dari CMS menu Footer dan Navbar)
        View::composer('components.web.footer', function ($view): void {
            $view->with('footer', app(SettingService::class)->footer());
        });

        // Identitas dan kontak perusahaan untuk halaman publik
        View::composer(['layouts.public', 'web.*'], function ($view): void {
            $view->with('company', app(SettingService::class)->company());
        });

        // Metadata SEO dan data terstruktur untuk halaman publik
        View::composer('layouts.public', function ($view): void {
            $route = request()->route();
            $seo = app(SeoService::class);

            $view->with([
                'seo' => $seo->forRoute($route?->getName() ?? 'home', $route?->parameters() ?? []),
                'seoSchema' => $seo->organizationSchema(),
            ]);
        });
    }

    private function registerAuthActivityLogs(): void
    {
        // Riwayat masuk dan keluar admin
        Event::listen(Login::class, fn (Login $event) => ActivityLog::record(
            ActivityAction::Login, $event->user, userId: $event->user->getAuthIdentifier(),
        ));

        Event::listen(Logout::class, function (Logout $event): void {
            if ($event->user) {
                ActivityLog::record(ActivityAction::Logout, $event->user, userId: $event->user->getAuthIdentifier());
            }
        });
    }
}
