<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('text_uz');
            $table->text('text_ru');
            $table->enum('type', [
                'text',
                'number',
                'phone',
                'choice',
                'number_range'
            ])->default('text');
            $table->json('options_uz')->nullable();
            $table->json('options_ru')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
