<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('menu_id')
                ->nullable()
                ->unique()
                ->after('bakery_id')
                ->constrained('menu')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['menu_id']);
            $table->dropUnique(['menu_id']);
            $table->dropColumn('menu_id');
        });
    }
};
