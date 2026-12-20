<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('toko', function (Blueprint $table) {
            $table->foreignId('bakery_id')
                ->nullable()
                ->unique()
                ->after('id')
                ->constrained('bakeries')
                ->nullOnDelete();
        });

        DB::table('toko')
            ->where('id', 1)
            ->update(['bakery_id' => 1]);
    }

    public function down(): void
    {
        Schema::table('toko', function (Blueprint $table) {
            $table->dropForeign(['bakery_id']);
            $table->dropUnique(['bakery_id']);
            $table->dropColumn('bakery_id');
        });
    }
};
