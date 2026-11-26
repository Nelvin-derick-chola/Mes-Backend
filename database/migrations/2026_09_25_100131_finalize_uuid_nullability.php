<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tables whose uuid must be NOT NULL.
     * Derived from getRouteKeyName() = 'uuid' + framework requirements + public API.
     */
    private array $required = [
        'users',
        'media',
        'failed_jobs',
        'images',
        'service_features',
        'service_categories',
    ];

    /**
     * Tables whose uuid can be NULL.
     * Row is always accessed via parent FK, id, slug, or key.
     */
    private array $nullable = [
        'page_revisions',
        'sections',
        'section_items',
        'section_types',
        'services',
        'team_categories',
        'team_members',
        'testimonials',
    ];

    public function up(): void
    {
        foreach ($this->required as $t) {
            Schema::table($t, fn (Blueprint $b) => $b->uuid('uuid')->nullable(false)->change());
        }
        foreach ($this->nullable as $t) {
            Schema::table($t, fn (Blueprint $b) => $b->uuid('uuid')->nullable()->change());
        }
    }

    public function down(): void
    {
        // intentionally a no-op — the previous state was inconsistent
    }
};