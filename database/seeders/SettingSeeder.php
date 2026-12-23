<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            ['key' => 'business_name', 'value' => 'My IT Business', 'group' => 'business'],
            ['key' => 'business_logo', 'value' => null, 'group' => 'business'],
            ['key' => 'business_address', 'value' => 'Dar es Salaam, Tanzania', 'group' => 'business'],
            ['key' => 'business_phone', 'value' => '+255 000 000 000', 'group' => 'business'],
            ['key' => 'business_email', 'value' => 'info@mybusiness.co.tz', 'group' => 'business'],
            ['key' => 'business_website', 'value' => 'https://mybusiness.co.tz', 'group' => 'business'],
            ['key' => 'business_tin', 'value' => '', 'group' => 'business'],
            ['key' => 'business_vat', 'value' => '', 'group' => 'business'],

            ['key' => 'currency', 'value' => 'TZS', 'group' => 'financial'],
            ['key' => 'invoice_prefix', 'value' => 'INV', 'group' => 'financial'],
            ['key' => 'receipt_prefix', 'value' => 'RCP', 'group' => 'financial'],
            ['key' => 'tax_percentage', 'value' => '0', 'group' => 'financial'],
            ['key' => 'payment_terms_days', 'value' => '7', 'group' => 'financial'],
            ['key' => 'bank_details', 'value' => '', 'group' => 'financial'],
            ['key' => 'mobile_money_instructions', 'value' => '', 'group' => 'financial'],

            ['key' => 'reminder_30_enabled', 'value' => '1', 'group' => 'subscription'],
            ['key' => 'reminder_14_enabled', 'value' => '1', 'group' => 'subscription'],
            ['key' => 'reminder_7_enabled', 'value' => '1', 'group' => 'subscription'],
            ['key' => 'reminder_expiry_enabled', 'value' => '1', 'group' => 'subscription'],
            ['key' => 'reminder_overdue_enabled', 'value' => '0', 'group' => 'subscription'],
            ['key' => 'grace_period_days', 'value' => '7', 'group' => 'subscription'],

            ['key' => 'timezone', 'value' => 'Africa/Dar_es_Salaam', 'group' => 'general'],
            ['key' => 'date_format', 'value' => 'd/m/Y', 'group' => 'general'],
            ['key' => 'app_name', 'value' => 'Hosting BMS', 'group' => 'general'],
        ];

        foreach ($defaults as $setting) {
            Setting::firstOrCreate(
                ['key' => $setting['key']],
                ['value' => $setting['value'], 'group' => $setting['group']]
            );
        }
    }
}