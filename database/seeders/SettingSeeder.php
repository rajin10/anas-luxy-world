<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'logo' => 'uliabazar-logo.png',
            'auth_logo' => 'uliabazar-logo.png',
            'site_name' => 'উলিয়া বাজার',
            'site_title' => 'উলিয়া বাজার',
            'TOP_HEADER_STYLE' => '1',
            'MAIN_MENU_STYLE' => '1',
            'CURRENCY_CODE' => 'BDT',
            'CURRENCY_CODE_MIN' => '৳',
            'CURRENCY_ICON' => '৳',
            'COUNTRY_SERVE' => 'Bangladesh',
            'SITE_INFO_PHONE' => '01632262346',
            'SITE_INFO_ADDRESS' => '',
            'CHECKOUT_TYPE' => '1',
            'GUEST_CHECKOUT' => '1',
            'is_point' => '0',
            'Default_Point' => '0',
            'facebook' => '',
            'instagram' => '',
            'youtube' => '',
            'whatsapp' => '8801632262346',
            // Payment gateway toggles. Stored as JSON strings ('true'/'false') to
            // match SettingController::setting_g(); the storefront checks == 'true',
            // so the legacy '1' values left every method hidden at checkout.
            'g_cod' => json_encode(true),
            'g_bkash' => json_encode(false),
            'g_bank' => json_encode(false),
            'g_nagad' => json_encode(false),
            'g_rocket' => json_encode(false),

            // Do not publish placeholder payment accounts; enable these after
            // Ulia Bazar supplies verified payment instructions.
            'bkash' => '',
            'nagad' => '',
            'rocket' => '',
            'bank_name' => '',
            'bank_account' => '',
            'branch_name' => '',
            'holder_name' => '',
            'routing' => '',

            // Hero slider: show it, using style 1 (overlay click-through fixed in E2).
            'SLIDER_LAYOUT_STATUS' => '1',
            'SLIDER_LAYOUT' => '1',

            // Storefront feature toggles.
            'wishlist_status' => '1',
            'google_login_status' => '0', // off until Google OAuth creds are added to .env

            // Brand palette — seeded with today's storefront colors so the admin
            // Color Settings screen reflects the live look and drives it going forward.
            'PRIMARY_COLOR' => '#f85606',
            'PRIMARY_BG_TEXT_COLOR' => '#ffffff',
            'SECONDARY_COLOR' => '#1e293b',
            'OPTIONAL_COLOR' => '#f2d231',
            'OPTIONAL_BG_TEXT_COLOR' => '#000000',
            'MAIN_MENU_BG' => '#ffffff',
            'MAIN_MENU_ul_li_color' => '#1e293b',
        ];

        foreach ($settings as $name => $value) {
            Setting::updateOrCreate(['name' => $name], ['value' => $value]);
        }
    }
}
