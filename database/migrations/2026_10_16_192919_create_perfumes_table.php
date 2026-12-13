<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('perfumes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('brand');
            $table->string('concentration')->default('Eau de Parfum');
            $table->string('category')->default('Daily Driver');
            $table->integer('size_ml')->default(100);
            $table->integer('remaining_ml')->default(100);
            $table->string('season')->default('All Season');
            $table->string('top_notes')->nullable();
            $table->string('heart_notes')->nullable();
            $table->string('base_notes')->nullable();
            $table->string('longevity')->default('Long Lasting (8-10h)');
            $table->string('sillage')->default('Moderate');
            $table->decimal('rating', 3, 1)->default(4.8);
            $table->string('image_url')->nullable();
            $table->decimal('price_paid', 10, 2)->nullable();
            $table->string('batch_code')->nullable();
            $table->string('perfumer')->nullable();
            $table->integer('year_released')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_favorite')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perfumes');
    }
};
