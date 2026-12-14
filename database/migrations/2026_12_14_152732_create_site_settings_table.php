<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('brand_name')->default('DEODEI Beauty For Life');
            $table->string('whatsapp_number')->nullable();
            $table->text('whatsapp_template')->nullable();
            $table->string('instagram_handle')->nullable();
            $table->string('facebook_name')->nullable();
            $table->string('email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
