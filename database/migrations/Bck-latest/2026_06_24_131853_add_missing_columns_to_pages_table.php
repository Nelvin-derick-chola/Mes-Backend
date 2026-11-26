<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('pages', function (Blueprint $table) {
        // Add missing columns
        if (!Schema::hasColumn('pages', 'description')) {
            $table->text('description')->nullable()->after('title');
        }
        
        if (!Schema::hasColumn('pages', 'meta_title')) {
            $table->string('meta_title')->nullable()->after('description');
        }
        
        if (!Schema::hasColumn('pages', 'meta_description')) {
            $table->text('meta_description')->nullable()->after('meta_title');
        }
        
        if (!Schema::hasColumn('pages', 'meta_keywords')) {
            $table->string('meta_keywords')->nullable()->after('meta_description');
        }
        
        if (!Schema::hasColumn('pages', 'settings')) {
            $table->json('settings')->nullable()->after('meta_keywords');
        }
    });
}

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn([
                'description',
                'meta_title',
                'meta_description',
                'meta_keywords',
                'settings'
            ]);
        });
    }
};