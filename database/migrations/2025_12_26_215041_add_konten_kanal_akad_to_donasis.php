<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donasis', function (Blueprint $table) {
            $table->string('konten')->nullable()->after('program_id');
            $table->string('kanal')->nullable()->after('konten');
            $table->string('akad')->nullable()->after('kanal');
        });
    }

    public function down(): void
    {
        Schema::table('donasis', function (Blueprint $table) {
            $table->dropColumn(['konten', 'kanal', 'akad']);
        });
    }
};
