<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengumumans', function (Blueprint $table) {
            if (! Schema::hasColumn('pengumumans', 'biaya')) {
                $table->unsignedInteger('biaya')->default(0)->after('kuota');
            }
            if (! Schema::hasColumn('pengumumans', 'info_pembayaran')) {
                $table->string('info_pembayaran')->nullable()->after('biaya');
            }
        });

        Schema::table('pendaftarans', function (Blueprint $table) {
            if (! Schema::hasColumn('pendaftarans', 'bukti_bayar')) {
                $table->string('bukti_bayar')->nullable()->after('no_hp');
            }
            if (! Schema::hasColumn('pendaftarans', 'status_pembayaran')) {
                $table->string('status_pembayaran')->default('Gratis')->after('bukti_bayar');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            $table->dropColumn(['bukti_bayar', 'status_pembayaran']);
        });

        Schema::table('pengumumans', function (Blueprint $table) {
            $table->dropColumn(['biaya', 'info_pembayaran']);
        });
    }
};