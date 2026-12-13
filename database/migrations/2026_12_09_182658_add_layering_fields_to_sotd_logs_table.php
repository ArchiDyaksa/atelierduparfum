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
        Schema::table('sotd_logs', function (Blueprint $table) {
            $table->boolean('is_layering')->default(false)->after('brand');
            $table->foreignId('secondary_perfume_id')->nullable()->after('is_layering')->constrained('perfumes')->nullOnDelete();
            $table->string('secondary_perfume_name')->nullable()->after('secondary_perfume_id');
            $table->string('secondary_brand')->nullable()->after('secondary_perfume_name');
            $table->integer('secondary_sprays')->nullable()->after('secondary_brand');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sotd_logs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('secondary_perfume_id');
            $table->dropColumn([
                'is_layering',
                'secondary_perfume_name',
                'secondary_brand',
                'secondary_sprays',
            ]);
        });
    }
};
