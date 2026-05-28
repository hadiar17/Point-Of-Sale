<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'cafe_name',       'value' => 'Cafe Kita', 'group' => 'general'],
            ['key' => 'cafe_address',    'value' => 'Jl. Contoh No. 1, Kota', 'group' => 'general'],
            ['key' => 'cafe_phone',      'value' => '021-12345678', 'group' => 'general'],
            ['key' => 'cafe_email',      'value' => 'info@cafekita.com', 'group' => 'general'],
            ['key' => 'tax_percentage',  'value' => '11', 'type' => 'integer', 'group' => 'finance'],
            ['key' => 'service_charge',  'value' => '5', 'type' => 'integer', 'group' => 'finance'],
            ['key' => 'receipt_footer',  'value' => 'Terima kasih telah berkunjung!', 'group' => 'receipt'],
            ['key' => 'currency_symbol', 'value' => 'Rp', 'group' => 'finance'],
        ];

        foreach ($settings as $s) {
            Setting::updateOrCreate(['key' => $s['key']], $s);
        }
    }
}