<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('group')->default('general');
            $table->timestamps();
        });

        // Insert defaults
        DB::table('settings')->insert([
            ['key' => 'site_logo', 'value' => '/images/logo.png', 'group' => 'general', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'site_footer_text', 'value' => '© 2024 Mercury Express Logistics. All rights reserved.', 'group' => 'general', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'social_facebook', 'value' => 'https://facebook.com/mercuryexpress', 'group' => 'social', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'social_twitter', 'value' => 'https://twitter.com/mercuryexpress', 'group' => 'social', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'social_linkedin', 'value' => 'https://linkedin.com/company/mercuryexpress', 'group' => 'social', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'social_instagram', 'value' => 'https://instagram.com/mercuryexpress', 'group' => 'social', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'social_whatsapp', 'value' => '+260760000008', 'group' => 'social', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('settings');
    }
};