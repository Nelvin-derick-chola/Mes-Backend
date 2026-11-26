<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('section_types', function (Blueprint $table) {
            // Add missing columns
            if (!Schema::hasColumn('section_types', 'icon')) {
                $table->string('icon')->nullable()->after('name');
            }
            
            if (!Schema::hasColumn('section_types', 'fields')) {
                $table->json('fields')->nullable()->after('description');
            }
            
            if (!Schema::hasColumn('section_types', 'settings')) {
                $table->json('settings')->nullable()->after('fields');
            }
            
            if (!Schema::hasColumn('section_types', 'item_fields')) {
                $table->json('item_fields')->nullable()->after('settings');
            }
        });
    }

    public function down(): void
    {
        Schema::table('section_types', function (Blueprint $table) {
            $table->dropColumn(['icon', 'fields', 'settings', 'item_fields']);
        });
    }
};