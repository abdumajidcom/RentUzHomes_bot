<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('region');
            $table->string('address')->nullable();
            $table->enum('deal_type', ['rent', 'sale']);
            $table->enum('property_type', ['apartment', 'house', 'commercial', 'land']);
            $table->integer('price');
            $table->string('currency', 10)->default('USD');
            $table->integer('rooms')->nullable();
            $table->float('area')->nullable();
            $table->integer('floor')->nullable();
            $table->integer('total_floors')->nullable();
            $table->string('contact_phone', 20);
            $table->json('photos')->nullable();
            $table->string('telegram_link')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
