<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;  // ✅ Add this line

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sections', function (Blueprint $table) {
            // ✅ Add columns only if they don't exist
            if (!Schema::hasColumn('sections', 'uuid')) {
                $table->uuid('uuid')->unique()->after('id');
            }
            
            if (!Schema::hasColumn('sections', 'page_id')) {
                $table->foreignId('page_id')->constrained()->onDelete('cascade')->after('uuid');
            }
            
            if (!Schema::hasColumn('sections', 'section_type_id')) {
                $table->foreignId('section_type_id')->nullable()->constrained()->onDelete('set null')->after('page_id');
            }
            
            if (!Schema::hasColumn('sections', 'key')) {
                $table->string('key')->after('section_type_id');
            }
            
            if (!Schema::hasColumn('sections', 'name')) {
                $table->string('name')->after('key');
            }
            
            if (!Schema::hasColumn('sections', 'type')) {
                $table->string('type')->after('name');
            }
            
            if (!Schema::hasColumn('sections', 'order')) {
                $table->integer('order')->default(0)->after('type');
            }
            
            if (!Schema::hasColumn('sections', 'settings')) {
                $table->json('settings')->nullable()->after('order');
            }
            
            if (!Schema::hasColumn('sections', 'content')) {
                $table->json('content')->nullable()->after('settings');
            }
            
            if (!Schema::hasColumn('sections', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('content');
            }
            
            if (!Schema::hasColumn('sections', 'deleted_at')) {
                $table->softDeletes()->after('is_active');
            }
        });

        // ✅ Add unique constraint using raw SQL instead of DB facade
        try {
            // Check if the constraint exists
            $constraintExists = DB::select("SELECT COUNT(*) as count FROM information_schema.TABLE_CONSTRAINTS 
                WHERE TABLE_SCHEMA = DATABASE() 
                AND TABLE_NAME = 'sections' 
                AND CONSTRAINT_NAME = 'sections_page_id_key_unique'");
            
            if ($constraintExists[0]->count == 0) {
                // Check if the columns exist before adding the constraint
                $pageIdExists = Schema::hasColumn('sections', 'page_id');
                $keyExists = Schema::hasColumn('sections', 'key');
                
                if ($pageIdExists && $keyExists) {
                    DB::statement('ALTER TABLE sections ADD CONSTRAINT sections_page_id_key_unique UNIQUE (page_id, `key`)');
                }
            }
        } catch (\Exception $e) {
            // Constraint might already exist, continue
        }
    }

    public function down(): void
    {
        Schema::table('sections', function (Blueprint $table) {
            $table->dropColumn([
                'uuid',
                'page_id',
                'section_type_id',
                'key',
                'name',
                'type',
                'order',
                'settings',
                'content',
                'is_active',
                'deleted_at',
            ]);
        });
    }
};