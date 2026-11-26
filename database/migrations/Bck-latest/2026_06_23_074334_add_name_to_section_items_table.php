<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
// In the migration file
public function up()
{
    Schema::table('section_items', function (Blueprint $table) {
        $table->string('name')->nullable()->after('key');
    });
}

public function down()
{
    Schema::table('section_items', function (Blueprint $table) {
        $table->dropColumn('name');
    });
}
};

