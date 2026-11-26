<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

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
            
            if (!Schema::hasColumn('sections', 'key')) {
                $table->string('key')->unique()->after('page_id');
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

        // ✅ Add indexes separately with existence check
        try {
            Schema::table('sections', function (Blueprint $table) {
                // Check if index exists before adding
                $connection = Schema::getConnection();
                $tableName = 'sections';
                $indexName = 'sections_page_id_order_index';
                
                $exists = $connection->select(
                    "SELECT COUNT(*) as count FROM information_schema.STATISTICS 
                    WHERE TABLE_SCHEMA = DATABASE() 
                    AND TABLE_NAME = ? 
                    AND INDEX_NAME = ?",
                    [$tableName, $indexName]
                );
                
                if ($exists[0]->count == 0) {
                    $table->index(['page_id', 'order']);
                }
            });
        } catch (\Exception $e) {
            // Index already exists or error, continue
        }
    }

    public function down(): void
    {
        Schema::table('sections', function (Blueprint $table) {
            $table->dropColumn([
                'uuid',
                'page_id',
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