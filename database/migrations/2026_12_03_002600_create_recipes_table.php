<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description');
            $table->string('category')->index();
            $table->json('ingredients');
            $table->json('keywords');
            $table->unsignedSmallInteger('prep_time_minutes');
            $table->unsignedSmallInteger('cook_time_minutes');
            $table->unsignedTinyInteger('servings');
            $table->string('difficulty');
            $table->string('recipe_type')->default('Other')->index();
            $table->unsignedTinyInteger('personal_rating')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};
