<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengumumans', function (Blueprint $table) {
            if (! Schema::hasColumn('pengumumans', 'is_pinned')) {
                $table->boolean('is_pinned')->default(false)->after('bisa_daftar');
            }
            if (! Schema::hasColumn('pengumumans', 'batas_daftar')) {
                $table->date('batas_daftar')->nullable()->after('is_pinned');
            }
        });

        Schema::table('pendaftarans', function (Blueprint $table) {
            if (! Schema::hasColumn('pendaftarans', 'status_kehadiran')) {
                $table->string('status_kehadiran')->default('Terdaftar')->after('no_hp');
            }
        });

        if (! Schema::hasTable('bookmarks')) {
            Schema::create('bookmarks', function (Blueprint $table) {$table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();$table->foreignId('pengumuman_id')->constrained('pengumumans')->cascadeOnDelete();
                $table->timestamps();$table->unique(['user_id', 'pengumuman_id']);
            });
        }

        if (! Schema::hasTable('apresiasis')) {
            Schema::create('apresiasis', function (Blueprint $table) {$table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();$table->foreignId('pengumuman_id')->constrained('pengumumans')->cascadeOnDelete();
                $table->timestamps();$table->unique(['user_id', 'pengumuman_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('apresiasis');
        Schema::dropIfExists('bookmarks');

        Schema::table('pendaftarans', function (Blueprint $table) {
            if (Schema::hasColumn('pendaftarans', 'status_kehadiran')) {
                $table->dropColumn('status_kehadiran');
            }
        });

        Schema::table('pengumumans', function (Blueprint $table) {
            if (Schema::hasColumn('pengumumans', 'batas_daftar')) {
                $table->dropColumn('batas_daftar');
            }
            if (Schema::hasColumn('pengumumans', 'is_pinned')) {
                $table->dropColumn('is_pinned');
            }
        });
    }
};