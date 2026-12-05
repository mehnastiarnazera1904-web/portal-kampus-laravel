<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengumumans', function (Blueprint $table) {
            $table->string('gambar')->nullable()->after('isi');
            $table->string('pemenang_atau_pembicara')->nullable()->after('gambar');
            $table->boolean('bisa_daftar')->default(false)->after('pemenang_atau_pembicara');
            $table->unsignedInteger('kuota')->nullable()->after('bisa_daftar');
        });
    }

    public function down(): void
    {
        Schema::table('pengumumans', function (Blueprint $table) {
            $table->dropColumn(['gambar', 'pemenang_atau_pembicara', 'bisa_daftar', 'kuota']);
        });
    }
};