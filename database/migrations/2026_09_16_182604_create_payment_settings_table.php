<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_settings', function (Blueprint $table) {
            $table->id();

            // personal (send money) numbers
            $table->string('bkash_personal_number')->nullable();
            $table->boolean('bkash_personal_enabled')->default(true);

            $table->string('nagad_personal_number')->nullable();
            $table->boolean('nagad_personal_enabled')->default(true);

            $table->string('rocket_personal_number')->nullable();
            $table->boolean('rocket_personal_enabled')->default(true);

            // bKash merchant (checkout API) credentials
            $table->string('bkash_merchant_username')->nullable();
            $table->string('bkash_merchant_password')->nullable();
            $table->string('bkash_merchant_app_key')->nullable();
            $table->string('bkash_merchant_app_secret')->nullable();
            $table->boolean('bkash_merchant_enabled')->default(false);

            // Nagad merchant credentials
            $table->string('nagad_merchant_id')->nullable();
            $table->text('nagad_merchant_public_key')->nullable();
            $table->text('nagad_merchant_private_key')->nullable();
            $table->boolean('nagad_merchant_enabled')->default(false);

            // SSLCommerz credentials
            $table->string('sslcommerz_store_id')->nullable();
            $table->string('sslcommerz_store_password')->nullable();
            $table->boolean('sslcommerz_sandbox')->default(true);
            $table->boolean('sslcommerz_enabled')->default(false);

            // cash on delivery
            $table->boolean('cod_enabled')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_settings');
    }
};
