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
        Schema::table('top_ten_items', function (Blueprint $table) {
            // Hapus unique constraint lama pada rank saja
            $table->dropUnique(['rank']);

            // Tambah kolom list_type dengan default 'universal'
            $table->string('list_type', 30)->default('universal')->after('id');

            // Unique constraint baru: rank + list_type
            $table->unique(['list_type', 'rank'], 'top_ten_items_list_type_rank_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('top_ten_items', function (Blueprint $table) {
            $table->dropUnique('top_ten_items_list_type_rank_unique');
            $table->dropColumn('list_type');
            $table->unique('rank');
        });
    }
};
