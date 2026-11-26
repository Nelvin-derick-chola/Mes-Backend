<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_features', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('service_id')->constrained()->onDelete('cascade');
            $table->string('feature');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            
            $table->index('service_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_features');
    }
};