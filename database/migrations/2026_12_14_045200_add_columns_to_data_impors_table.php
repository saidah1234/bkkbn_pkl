<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_impors', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('batch_id', 36)->index();
            $table->string('nama_file')->nullable();

            $table->dateTime('tanggal')->nullable();
            $table->string('nik', 30)->nullable();
            $table->string('nama_kepala_keluarga')->nullable();
            $table->string('jenis_layanan')->nullable();
            $table->text('alamat')->nullable();
            $table->string('status')->nullable();

            $table->boolean('is_valid')->default(false);
            $table->text('keterangan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('data_impors', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropIndex(['batch_id']);

            $table->dropColumn([
                'user_id',
                'batch_id',
                'nama_file',
                'tanggal',
                'nik',
                'nama_kepala_keluarga',
                'jenis_layanan',
                'alamat',
                'status',
                'is_valid',
                'keterangan',
            ]);
        });
    }
};