<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->string('facebook_group_link')->nullable()->after('intro_video_url');
            $table->string('whatsapp_group_link')->nullable()->after('facebook_group_link');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['facebook_group_link', 'whatsapp_group_link']);
        });
    }
};
