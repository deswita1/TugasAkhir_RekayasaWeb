<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // SISWA
        Schema::table('siswas', function (Blueprint $table) {
            if (!Schema::hasColumn('siswas', 'created_at')) {
                $table->timestamp('created_at')->nullable();
            }
            if (!Schema::hasColumn('siswas', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });

        // GURU
        Schema::table('gurus', function (Blueprint $table) {
            if (!Schema::hasColumn('gurus', 'created_at')) {
                $table->timestamp('created_at')->nullable();
            }
            if (!Schema::hasColumn('gurus', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });

        // KELAS
        Schema::table('kelas', function (Blueprint $table) {
            if (!Schema::hasColumn('kelas', 'created_at')) {
                $table->timestamp('created_at')->nullable();
            }
            if (!Schema::hasColumn('kelas', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        // optional (boleh dikosongkan)
    }
};
