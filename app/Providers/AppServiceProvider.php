<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

if (!function_exists('getSetting')) {
    function getSetting(string $key, mixed $default = null): mixed
    {
        return Setting::get($key, $default);
    }
}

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
        View::composer('*', function ($view) {
            $waNum = Setting::get('whatsapp_number', '');
            $cleanWa = $waNum ? preg_replace('/[^0-9]/', '', (string)$waNum) : '';
            if ($cleanWa) {
                $cleanWa = ltrim($cleanWa, '+');
                if (str_starts_with($cleanWa, '0')) {
                    $cleanWa = '92' . substr($cleanWa, 1);
                }
            }

            $storePhone = Setting::get('store_phone', '');
            $storeEmail = Setting::get('store_email', '');
            $storeAddress = Setting::get('store_address', '');
            $socialInstagram = Setting::get('social_instagram', '');
            $socialFacebook = Setting::get('social_facebook', '');
            $socialTiktok = Setting::get('social_tiktok', '');
            $socialYoutube = Setting::get('social_youtube', '');

            $view->with([
                'whatsappNumber' => $cleanWa ?: null,
                'announcementText' => Setting::get('announcement_text', '15 Oils & 20+ Jari Botiyan • 100% Khalis Herbal Hair Oil • Poore Pakistan Mein Free COD'),
                'storePhone' => $storePhone ?: null,
                'storeEmail' => $storeEmail ?: null,
                'storeName' => Setting::get('store_name', "Amber's Roots"),
                'storeAddress' => $storeAddress ?: null,
                'socialInstagram' => $socialInstagram ?: null,
                'socialFacebook' => $socialFacebook ?: null,
                'socialTiktok' => $socialTiktok ?: null,
                'socialYoutube' => $socialYoutube ?: null,

                // Dynamic Brand Theme & Color Scheme
                'themePreset' => Setting::get('theme_preset', 'royal_emerald'),
                'themePrimaryGold' => Setting::get('theme_primary_gold', '#c9931b'),
                'themeGoldLight' => Setting::get('theme_gold_light', '#fae092'),
                'themeGoldDark' => Setting::get('theme_gold_dark', '#8c5e03'),
                'themeBotanicalDeep' => Setting::get('theme_botanical_deep', '#062112'),
                'themeBotanicalDark' => Setting::get('theme_botanical_dark', '#0a331a'),
                'themeDarkSurface' => Setting::get('theme_dark_surface', '#0f4423'),
                'themeCreamBg' => Setting::get('theme_cream_bg', '#fbf9f4'),
                'themeLeafAccent' => Setting::get('theme_leaf_accent', '#2d6a4f'),
                'themeAnnouncementBg' => Setting::get('theme_announcement_bg', '#062112'),
                'themeAnnouncementText' => Setting::get('theme_announcement_text', '#fae092'),
            ]);
        });
    }
}
