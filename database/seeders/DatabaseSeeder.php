<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Order matters — the list below is sorted by dependency:
     *   1. Users / categories with no dependencies
     *   2. Pages + templates
     *   3. Section types → sections → section items
     *   4. Services (needs categories)
     *   5. Team members (needs categories)
     *   6. Testimonials (optionally references users)
     *   7. Settings
     */
    public function run(): void
    {
        $this->command->info('');
        $this->command->info('┌─────────────────────────────────────────────┐');
        $this->command->info('│  Seeding MES database                       │');
        $this->command->info('└─────────────────────────────────────────────┘');
        $this->command->info('');

        $this->call([
            // ── 1. Users ────────────────────────────────────────────
            AdminUserSeeder::class,

            // ── 2. Pages & templates ────────────────────────────────
            PageTemplateSeeder::class,
            PageSeeder::class,

            // ── 3. Section types → sections → items ─────────────────
            SectionTypeSeeder::class,
            SectionSeeder::class,
            SectionItemSeeder::class,

            // ── 4. Services ─────────────────────────────────────────
            ServiceCategorySeeder::class,
            ServiceSeeder::class,

            // ── 5. Team ─────────────────────────────────────────────
            TeamCategorySeeder::class,
            TeamMemberSeeder::class,

            // ── 6. Testimonials ─────────────────────────────────────
            TestimonialSeeder::class,

            // ── 7. Settings ─────────────────────────────────────────
            SettingSeeder::class,
        ]);

        $this->command->info('');
        $this->command->info('All seeders completed.');
        $this->command->info('');
    }
}