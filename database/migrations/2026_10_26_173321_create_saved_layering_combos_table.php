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
        Schema::create('saved_layering_combos', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Contoh: "Sweet Amber Oceanic Fusion"
            $table->foreignId('perfume_a_id')->constrained('perfumes')->onDelete('cascade'); // Base
            $table->foreignId('perfume_b_id')->constrained('perfumes')->onDelete('cascade'); // Accent
            $table->integer('compatibility_score');
            $table->string('spray_ratio'); // Contoh: "2 Spray Base + 3 Spray Accent"
            $table->text('application_technique')->nullable();
            $table->text('notes_bridge')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('saved_layering_combos');
    }
};
