<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding site settings...');

        // Settings are grouped for the admin UI and marked public
        // so the public site can read them via /api/v1/settings/public.
        //
        // Columns in the migration:
        //   key, value, type, is_public, group
        //
        // Types we use:
        //   'string'  → plain text
        //   'json'    → JSON-encoded value (social_links)
        //   'boolean' → '1' / '0'
        //   'integer' → numeric string
        $settings = [
            // ── General ──────────────────────────────────────────
            [
                'key'       => 'site_name',
                'value'     => 'Mercury Express Logistics',
                'type'      => 'string',
                'group'     => 'general',
                'is_public' => true,
            ],
            [
                'key'       => 'site_logo',
                'value'     => '/images/logo.png',
                'type'      => 'string',
                'group'     => 'general',
                'is_public' => true,
            ],
            [
                'key'       => 'site_tagline',
                'value'     => 'Your trusted logistics partner',
                'type'      => 'string',
                'group'     => 'general',
                'is_public' => true,
            ],
            [
                'key'       => 'site_copyright',
                'value'     => '© ' . date('Y') . ' Mercury Express Logistics. All rights reserved.',
                'type'      => 'string',
                'group'     => 'general',
                'is_public' => true,
            ],

            // ── Contact ──────────────────────────────────────────
            [
                'key'       => 'contact_email',
                'value'     => 'enquiries@mercury.co.zm',
                'type'      => 'string',
                'group'     => 'contact',
                'is_public' => true,
            ],
            [
                'key'       => 'contact_phone',
                'value'     => '+260 971 269 390',
                'type'      => 'string',
                'group'     => 'contact',
                'is_public' => true,
            ],
            [
                'key'       => 'contact_address',
                'value'     => 'Plot 6392 Dundudza Chididza Road, Longacres, Lusaka, Zambia',
                'type'      => 'string',
                'group'     => 'contact',
                'is_public' => true,
            ],

            // ── Social links (stored as JSON string) ─────────────
            [
                'key'       => 'social_links',
                'value'     => json_encode([
                    [
                        'id'       => '1',
                        'platform' => 'facebook',
                        'url'      => 'https://facebook.com/mercuryexpress',
                    ],
                    [
                        'id'       => '2',
                        'platform' => 'linkedin',
                        'url'      => 'https://linkedin.com/company/mercury-express-logistics',
                    ],
                    [
                        'id'       => '3',
                        'platform' => 'twitter',
                        'url'      => 'https://twitter.com/mercuryexpress',
                    ],
                ]),
                'type'      => 'json',
                'group'     => 'social',
                'is_public' => true,
            ],

            // ── SEO defaults ─────────────────────────────────────
            [
                'key'       => 'meta_title',
                'value'     => 'Mercury Express Logistics | Trusted Courier & Freight in Zambia',
                'type'      => 'string',
                'group'     => 'seo',
                'is_public' => true,
            ],
            [
                'key'       => 'meta_description',
                'value'     => 'Leading logistics and courier services in Zambia. Fast, reliable, and secure shipping nationwide and internationally.',
                'type'      => 'string',
                'group'     => 'seo',
                'is_public' => true,
            ],
            [
                'key'       => 'meta_keywords',
                'value'     => 'logistics, courier, shipping, Zambia, Mercury Express, delivery',
                'type'      => 'string',
                'group'     => 'seo',
                'is_public' => true,
            ],
        ];

        $created = 0;
        $updated = 0;

        foreach ($settings as $data) {
            $setting = Setting::firstOrNew(['key' => $data['key']]);
            $isNew   = ! $setting->exists;

            $setting->fill([
                'value'     => $data['value'],
                'type'      => $data['type'],
                'group'     => $data['group'],
                'is_public' => $data['is_public'],
            ]);

            $setting->save();

            $isNew ? $created++ : $updated++;
        }

        $this->command->info(
            "Settings seeded: {$created} created, {$updated} updated."
        );
    }
}