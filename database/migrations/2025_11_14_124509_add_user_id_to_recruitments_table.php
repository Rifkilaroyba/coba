<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('recruitments', function (Blueprint $table) {

            // Tambah kolom user_id
            if (!Schema::hasColumn('recruitments', 'user_id')) {
                $table->unsignedBigInteger('user_id')->after('id');

                // Foreign key ke tabel users
                $table->foreign('user_id')
                    ->references('id')
                    ->on('users')
                    ->onDelete('cascade');
            }

            // Tambah kolom job_id jika belum ada
            if (!Schema::hasColumn('recruitments', 'job_id')) {
                $table->unsignedBigInteger('job_id')->after('user_id');

                $table->foreign('job_id')
                    ->references('id')
                    ->on('jobs')
                    ->onDelete('cascade');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('recruitments', function (Blueprint $table) {

            if (Schema::hasColumn('recruitments', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }

            if (Schema::hasColumn('recruitments', 'job_id')) {
                $table->dropForeign(['job_id']);
                $table->dropColumn('job_id');
            }
        });
    }
};
