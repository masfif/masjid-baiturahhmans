<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use App\Models\KontakInformasi;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('*', function ($view) {

            $appName = null;
            $isSettingEmpty = true;

            /*
            |--------------------------------------------------------------------------
            | AMBIL NAMA APLIKASI (GABUNGAN & AMAN)
            |--------------------------------------------------------------------------
            */
            try {
                // Antisipasi perbedaan nama tabel / migration belum jalan
                if (
                    Schema::hasTable('kontak_informasis') ||
                    Schema::hasTable('kontakinformasis')
                ) {
                    $kontak = KontakInformasi::first();

                    if (!empty($kontak?->nama_aplikasi)) {
                        $appName = $kontak->nama_aplikasi;
                        $isSettingEmpty = false;
                    }
                }
            } catch (\Throwable $e) {
                // abaikan agar view tidak error
            }

            /*
            |--------------------------------------------------------------------------
            | SHARE KE SEMUA VIEW
            |--------------------------------------------------------------------------
            */
            $view->with([
                // dari file kamu
                'appName' => $appName ?? 'Admin Panel',

                // dari file teman
                'isSettingEmpty' => $isSettingEmpty,
            ]);
        });
    }
}
