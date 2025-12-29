<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('donasis', function (Blueprint $table) {

        if (!Schema::hasColumn('donasis', 'tipe')) {
            $table->enum('tipe', ['online', 'offline'])
                  ->default('online')
                  ->after('program_id');
        }

        if (!Schema::hasColumn('donasis', 'tanggal_transaksi')) {
            $table->date('tanggal_transaksi')
                  ->nullable()
                  ->after('nominal');
        }

        if (!Schema::hasColumn('donasis', 'bukti_foto')) {
            $table->string('bukti_foto')
                  ->nullable()
                  ->after('tanggal_transaksi');
        }
    });
}


public function down(): void
{
    //
}

};
