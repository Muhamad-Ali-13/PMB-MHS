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
        Schema::create('pembayaran', function (Blueprint $table) {

            $table->string('kode_pembayaran')->primary();

            $table->string('kode_pendaftaran');
            $table->foreign('kode_pendaftaran')
                ->references('kode_pendaftaran')
                ->on('calon_mahasiswa')
                ->onDelete('cascade');

            $table->string('kode_prodi');
            $table->foreign('kode_prodi')
                ->references('kode_prodi')
                ->on('program_studi')
                ->onDelete('cascade');

            $table->string('kode_fakultas');
            $table->foreign('kode_fakultas')
                ->references('kode_fakultas')
                ->on('fakultas')
                ->onDelete('cascade');

            $table->string('nama_lengkap');
            $table->string('bukti_pembayaran');
            $table->string('status');

            $table->unsignedBigInteger('validated_by')->nullable();
            $table->foreign('validated_by')
                ->references('id')
                ->on('users')
                ->onDelete('set null');

            $table->dateTime('validated_at')->nullable();
            $table->text('rejection_reason')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
