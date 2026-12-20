<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {
            if (!Schema::hasColumn('transaksi', 'nama_penerima')) {
                $table->string('nama_penerima', 100)->nullable();
            }

            if (!Schema::hasColumn('transaksi', 'no_hp_penerima')) {
                $table->string('no_hp_penerima', 20)->nullable();
            }

            if (!Schema::hasColumn('transaksi', 'tgl_ambil')) {
                $table->date('tgl_ambil')->nullable();
            }

            if (!Schema::hasColumn('transaksi', 'jam_ambil')) {
                $table->time('jam_ambil')->nullable();
            }
        });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();

            $table->foreignId('transaksi_id')
                ->constrained('transaksi')
                ->cascadeOnDelete();

            $table->string('metode_pembayaran', 50)->nullable();
            $table->string('kode_pembayaran', 100)->unique();

            $table->text('snap_token')->nullable();
            $table->text('snap_redirect_url')->nullable();

            $table->string('midtrans_transaction_id', 100)
                ->nullable()
                ->index();

            $table->string('status', 20)
                ->default('pending')
                ->index();

            $table->string('payment_type', 50)->nullable();
            $table->string('fraud_status', 30)->nullable();

            $table->timestamp('waktu_kedaluwarsa')->nullable();
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();

            $table->index(['transaksi_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');

        $columns = [
            'nama_penerima',
            'no_hp_penerima',
            'tgl_ambil',
            'jam_ambil',
        ];

        $existingColumns = array_filter(
            $columns,
            fn ($column) => Schema::hasColumn('transaksi', $column)
        );

        if (!empty($existingColumns)) {
            Schema::table('transaksi', function (Blueprint $table) use ($existingColumns) {
                $table->dropColumn($existingColumns);
            });
        }
    }
};
