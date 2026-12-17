<?php

namespace App\Providers;

use App\Models\Item;
use App\Models\SchoolSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        SchoolSetting::saved(fn () => Cache::forget('asetra.school_setting'));
        SchoolSetting::deleted(fn () => Cache::forget('asetra.school_setting'));
        Item::saved(fn () => Cache::forget('asetra.low_stock_count'));
        Item::deleted(fn () => Cache::forget('asetra.low_stock_count'));

        View::composer('layouts.app', function ($view) {
            $settingData = Cache::remember('asetra.school_setting', 60, function () {
                $setting = SchoolSetting::first(['school_name', 'active_semester', 'city']);

                return $setting?->only(['school_name', 'active_semester', 'city']);
            });
            $schoolSetting = is_array($settingData) ? (object) $settingData : null;
            $lowStockItemsCount = Cache::remember(
                'asetra.low_stock_count',
                60,
                fn () => Item::whereIn('item_type', ['atk', 'bahan_praktik'])
                    ->whereColumn('stock', '<=', 'min_stock')
                    ->count()
            );

            $view->with([
                'schoolSetting' => $schoolSetting,
                'lowStockItemsCount' => $lowStockItemsCount,
            ]);
        });
    }
}
