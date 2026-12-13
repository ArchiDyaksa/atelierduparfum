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
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('brand');
            $table->string('concentration')->nullable();
            $table->string('type')->default('Full Bottle');
            $table->string('priority')->default('Must Have (High)');
            $table->string('status')->default('Wishlist');
            $table->decimal('estimated_price', 10, 2)->nullable();
            $table->string('target_notes')->nullable();
            $table->string('blind_buy_risk')->default('Moderate');
            $table->text('reason')->nullable();
            $table->string('image_url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wishlists');
    }
};
