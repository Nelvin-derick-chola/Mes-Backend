<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('section_items', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('section_id')->constrained()->onDelete('cascade');
            $table->string('key'); // title, subtitle, description, image, button_text, etc.
            $table->text('value')->nullable();
            $table->string('type')->default('text'); // text, textarea, image, url, email, json, html
            $table->integer('order')->default(0);
            $table->json('settings')->nullable(); // validation rules, max length, etc.
            $table->timestamps();
            
            $table->unique(['section_id', 'key']);
            $table->index('order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('section_items');
    }
};