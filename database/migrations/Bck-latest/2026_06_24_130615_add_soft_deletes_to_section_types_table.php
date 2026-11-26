<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('section_types', function (Blueprint $table) {
            if (!Schema::hasColumn('section_types', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down(): void
    {
        Schema::table('section_types', function (Blueprint $table) {
            if (Schema::hasColumn('section_types', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }
};