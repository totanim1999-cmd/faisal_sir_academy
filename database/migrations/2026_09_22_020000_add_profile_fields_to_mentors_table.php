<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mentors', function (Blueprint $table) {
            $table->unsignedSmallInteger('experience_years')->nullable()->after('designation');
            $table->string('subjects')->nullable()->after('experience_years');
            $table->string('qualification')->nullable()->after('subjects');
        });
    }

    public function down(): void
    {
        Schema::table('mentors', function (Blueprint $table) {
            $table->dropColumn(['experience_years', 'subjects', 'qualification']);
        });
    }
};
