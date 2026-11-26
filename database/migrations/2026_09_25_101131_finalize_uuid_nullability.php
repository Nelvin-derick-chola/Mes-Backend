<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** uuid MUST be NOT NULL — resolved by uuid, or required by framework */
    private array $required = [
        'users',
        'media',
        'failed_jobs',
        'images',
        'service_features',
    ];

    /** uuid CAN be NULL — resolved by id / slug / key / parent FK */
    private array $nullable = [
        'page_revisions',
        'sections',
        'section_items',
        'section_types',
        'services',
        'service_categories',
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
        // no-op
    }
};