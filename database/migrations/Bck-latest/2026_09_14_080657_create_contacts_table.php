<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();

            // Sender info
            $table->string('name');
            $table->string('email');
            $table->string('phone', 50)->nullable();

            // Message
            $table->string('subject')->nullable();
            $table->text('message');

            // Status tracking
            $table->enum('status', ['new', 'read', 'replied', 'archived'])
                ->default('new');

            // Reply tracking (no user reference)
            $table->timestamp('read_at')->nullable();
            $table->timestamp('replied_at')->nullable();

            // Metadata for spam/audit
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();

            // Internal notes (JSON for flexibility)
            $table->json('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Indexes for common queries
            $table->index('email');
            $table->index('status');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};