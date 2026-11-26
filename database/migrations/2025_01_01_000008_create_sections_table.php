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
            $table->foreignId('page_id')->constrained('pages')->cascadeOnDelete();
            $table->foreignId('section_type_id')->nullable()->constrained('section_types')->nullOnDelete();
            $table->string('key');
            $table->string('name');
            $table->string('type');
            $table->integer('order')->default(0);
            $table->json('settings')->nullable();
            $table->longText('content')->nullable();
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->boolean('is_sticky')->default(false);
            $table->string('background_color')->nullable();
            $table->string('text_color')->nullable();
            $table->text('custom_css')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sections');
    }
};