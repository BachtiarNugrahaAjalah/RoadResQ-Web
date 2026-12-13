<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('infrastructure_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120)->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('damage_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('infrastructure_category_id')
                ->constrained('infrastructure_categories')
                ->cascadeOnDelete();
            $table->string('name', 120);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->unique(['infrastructure_category_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('damage_categories');
        Schema::dropIfExists('infrastructure_categories');
    }
};
