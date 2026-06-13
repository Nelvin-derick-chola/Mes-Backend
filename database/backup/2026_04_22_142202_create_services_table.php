<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_category_id')
                  ->constrained('service_categories')
                  ->onDelete('restrict')
                  ->comment('Foreign key to service_categories table');
            
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('short_description', 500)->nullable();
            $table->text('description')->nullable();
            $table->json('features')->nullable()->comment('Array of service features');
            $table->string('icon')->nullable()->comment('Icon class or identifier');
            $table->string('image')->nullable()->comment('Path to service image');
            $table->string('banner_image')->nullable()->comment('Path to banner image');
            $table->integer('sort_order')->default(0)->index();
            
            // Status flags
            $table->boolean('is_active')->default(true)->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('show_on_homepage')->default(false)->index();
            $table->boolean('show_on_services_page')->default(true)->index();
            
            // SEO fields
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->json('meta_keywords')->nullable();
            
            // Additional data
            $table->json('metadata')->nullable();
            
            // Timestamps
            $table->timestamps();
            $table->softDeletes();
            
            // Composite indexes for performance optimization
            $table->index(['service_category_id', 'is_active'], 'idx_category_active');
            $table->index(['is_active', 'is_featured'], 'idx_active_featured');
            $table->index(['is_active', 'show_on_homepage'], 'idx_active_homepage');
            $table->index(['sort_order', 'name'], 'idx_sort_name');
        });
        
        // Add full-text search index for better search performance (MySQL only)
        if (Schema::getConnection()->getDriverName() === 'mysql') {
            \Illuminate\Support\Facades\DB::statement('ALTER TABLE services ADD FULLTEXT INDEX ft_search (name, short_description, description)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};