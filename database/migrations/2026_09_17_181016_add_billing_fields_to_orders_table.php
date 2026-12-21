<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('guardian_name')->nullable()->after('name');
            $table->string('whatsapp_number')->nullable()->after('phone');
            $table->string('institution_name')->nullable()->after('address');
        });

        DB::statement('ALTER TABLE orders MODIFY email VARCHAR(255) NULL');
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['guardian_name', 'whatsapp_number', 'institution_name']);
        });

        DB::statement('ALTER TABLE orders MODIFY email VARCHAR(255) NOT NULL');
    }
};
