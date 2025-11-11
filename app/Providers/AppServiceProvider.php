<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\View\Composers\MenuComposer;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Cache;
use App\Models\Setting;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        try {
            if (Schema::hasTable('settings')) {
                // Ambil app_name dari cache, atau dari DB jika belum ada di cache
                $appName = Cache::rememberForever('setting_app_name', function () {
                    // Cari setting dengan key 'app_name' atau 'app.name'
                    // Sesuaikan 'app_name' dengan key yang Anda gunakan di database
                    $setting = Setting::find('app_name');
                    return $setting ? $setting->value : null;
                });

                // Jika appName ditemukan, override config default Laravel
                if ($appName) {
                    Config::set('app.name', $appName);
                }
            }
        } catch (\Exception $e) {
            // Tangani error jika koneksi DB gagal, misal saat menjalankan 'composer install'
            // Anda bisa me-log error ini jika perlu
            report($e);
        }
        // Daftarkan composer ke view navigasi
        View::composer('livewire.layout.navigation', MenuComposer::class);
    }
}
