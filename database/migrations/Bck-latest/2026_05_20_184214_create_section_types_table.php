
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('section_types', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('key')->unique(); // hero, carousel, grid, cta, stats, faq, testimonials
            $table->string('name');
            $table->string('description')->nullable();
            $table->string('component')->nullable(); // React component name
            $table->json('default_settings')->nullable();
            $table->json('allowed_fields')->nullable(); // Which fields this section type supports
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('section_types');
    }
};