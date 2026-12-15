<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'bakery_id')) {
                $table->foreignId('bakery_id')
                    ->nullable()
                    ->after('status')
                    ->constrained('bakeries')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'bakery_id')) {
                $table->dropConstrainedForeignId('bakery_id');
            }
        });
    }
};