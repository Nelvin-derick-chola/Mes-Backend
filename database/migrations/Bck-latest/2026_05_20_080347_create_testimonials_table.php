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
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            
            // Basic Information
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('position')->nullable();
            $table->string('company')->nullable();
            $table->text('content');
            
            // Rating & Media
            $table->tinyInteger('rating')->default(5)->unsigned()->comment('1-5 stars');
            $table->string('avatar')->nullable();
            
            // Display Settings
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            
            // Verification System
            $table->boolean('is_verified')->default(false);
            $table->timestamp('verified_at')->nullable();
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->string('verification_method')->nullable()->comment('admin, email');
            $table->string('verification_token')->nullable();
            $table->timestamp('token_expires_at')->nullable();
            
            // Additional Data
            $table->json('meta_data')->nullable();
            
            // Timestamps & Soft Delete
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes for performance
            $table->index(['is_active', 'sort_order']);
            $table->index('rating');
            $table->index('is_verified');
            $table->index('is_featured');
            $table->index('verification_token');
            $table->index('created_at');
            $table->index('email');
            
            // Foreign key
            $table->foreign('verified_by')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};