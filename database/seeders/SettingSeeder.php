<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // General Settings
            [
                'key' => 'site_name',
                'value' => 'ORETA',
                'type' => 'text'
            ],
            [
                'key' => 'site_description',
                'value' => 'Organisasi Remaja Tanah Nyaring - Mewujudkan pemuda yang beriman, kreatif, dan peduli sosial',
                'type' => 'textarea'
            ],
            [
                'key' => 'site_keywords',
                'value' => 'ORETA, organisasi remaja, tanah nyaring, pemuda, kegiatan sosial',
                'type' => 'text'
            ],
            [
                'key' => 'site_logo',
                'value' => null,
                'type' => 'image'
            ],
            [
                'key' => 'site_favicon',
                'value' => null,
                'type' => 'image'
            ],

            // Contact Information
            [
                'key' => 'address',
                'value' => 'Jorong Tanah Nyaring, Kecamatan Ampek Angkek, Kabupaten Agam, Sumatera Barat',
                'type' => 'textarea'
            ],
            [
                'key' => 'phone',
                'value' => '0812-3456-7890',
                'type' => 'text'
            ],
            [
                'key' => 'email',
                'value' => 'oreta.tanahnyaring@gmail.com',
                'type' => 'email'
            ],
            [
                'key' => 'whatsapp',
                'value' => '6281234567890',
                'type' => 'text'
            ],

            // Social Media
            [
                'key' => 'instagram',
                'value' => 'https://instagram.com/oreta_tanahnyaring',
                'type' => 'url'
            ],
            
            [
                'key' => 'facebook',
                'value' => 'https://facebook.com/oreta.tanahnyaring',
                'type' => 'url'
            ],
            [
                'key' => 'youtube',
                'value' => 'https://youtube.com/@oreta_tanahnyaring',
                'type' => 'url'
            ],
            [
                'key' => 'twitter',
                'value' => 'https://twitter.com/oreta_tanahnyaring',
                'type' => 'url'
            ],

            // Organization Info
            [
                'key' => 'founded_year',
                'value' => '2020',
                'type' => 'text'
            ],
            [
                'key' => 'total_members',
                'value' => '50',
                'type' => 'number'
            ],
            [
                'key' => 'vision',
                'value' => 'Mewujudkan pemuda-pemudi Tanah Nyaring yang beriman, berakhlak mulia, kreatif, peduli sosial, dan aktif dalam pembangunan jorong',
                'type' => 'textarea'
            ],
            [
                'key' => 'mission',
                'value' => json_encode([
                    'Pembinaan Keimanan dan Ketaqwaan',
                    'Pengembangan Bakat dan Kreativitas',
                    'Kepedulian Sosial dan Kemasyarakatan',
                    'Pelestarian Budaya Lokal',
                    'Partisipasi Aktif dalam Pembangunan'
                ]),
                'type' => 'json'
            ],

            // SEO Settings
            [
                'key' => 'meta_author',
                'value' => 'ORETA Team',
                'type' => 'text'
            ],
            [
                'key' => 'google_analytics',
                'value' => null,
                'type' => 'text'
            ],

            // Appearance
            [
                'key' => 'primary_color',
                'value' => '#FFD600',
                'type' => 'color'
            ],
            [
                'key' => 'secondary_color',
                'value' => '#E53935',
                'type' => 'color'
            ],
            [
                'key' => 'dark_mode_default',
                'value' => 'false',
                'type' => 'boolean'
            ],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }

        $this->command->info('Settings seeded successfully!');
    }
}
