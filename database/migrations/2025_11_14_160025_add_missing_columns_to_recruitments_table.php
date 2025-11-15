<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('recruitments', function (Blueprint $table) {
            if (!Schema::hasColumn('recruitments', 'user_id')) {
                $table->unsignedBigInteger('user_id')->after('id');
            }

            if (!Schema::hasColumn('recruitments', 'job_id')) {
                $table->unsignedBigInteger('job_id')->after('user_id');
            }

            if (!Schema::hasColumn('recruitments', 'name')) {
                $table->string('name')->after('job_id');
            }

            if (!Schema::hasColumn('recruitments', 'email')) {
                $table->string('email')->after('name');
            }

            if (!Schema::hasColumn('recruitments', 'address')) {
                $table->text('address')->after('email');
            }

            if (!Schema::hasColumn('recruitments', 'file')) {
                $table->string('file')->after('address');
            }

            if (!Schema::hasColumn('recruitments', 'status')) {
                $table->string('status')->default('Review Berkas Oleh HRD')->after('file');
            }
        });
    }

    public function down(): void
    {
        Schema::table('recruitments', function (Blueprint $table) {
            $table->dropColumn([
                'user_id',
                'job_id',
                'name',
                'email',
                'address',
                'file',
                'status'
            ]);
        });
    }
};
