<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('chat_id')->unique();
            $table->string('full_name')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('region')->nullable();
            $table->integer('age')->nullable();
            $table->string('family_status')->nullable();
            $table->integer('family_members')->nullable();
            $table->string('workplace')->nullable();
            $table->integer('budget_min')->nullable();
            $table->integer('budget_max')->nullable();
            $table->string('lang', 5)->default('uz');
            $table->string('state', 100)->default('');
            $table->text('state_data')->nullable();
            $table->boolean('is_completed')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
