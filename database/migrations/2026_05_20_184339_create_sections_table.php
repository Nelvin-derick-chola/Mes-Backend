// database/migrations/xxxx_xx_xx_000004_create_sections_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('page_id')->constrained()->onDelete('cascade');
            $table->foreignId('section_type_id')->constrained()->onDelete('cascade');
            $table->string('key')->nullable(); // Unique identifier within page
            $table->string('name');
            $table->integer('order')->default(0);
            $table->json('settings')->nullable(); // Layout, styling, animation settings
            $table->boolean('is_active')->default(true);
            $table->boolean('is_sticky')->default(false);
            $table->string('background_color')->nullable();
            $table->string('text_color')->nullable();
            $table->json('custom_css')->nullable();
            $table->timestamps();
            
            $table->index(['page_id', 'order']);
            $table->unique(['page_id', 'key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sections');
    }
};