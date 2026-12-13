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
        Schema::create('sotd_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('perfume_id')->nullable()->constrained('perfumes')->nullOnDelete();
            $table->string('perfume_name');
            $table->string('brand')->nullable();
            $table->date('date');
            $table->integer('sprays')->default(4);
            $table->string('spray_spots')->nullable();
            $table->string('weather')->nullable();
            $table->string('occasion')->nullable();
            $table->string('mood')->nullable();
            $table->integer('compliments_count')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sotd_logs');
    }
};
