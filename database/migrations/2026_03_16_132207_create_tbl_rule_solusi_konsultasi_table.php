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
    Schema::create('tbl_rule', function (Blueprint $table) {
        $table->id();
        $table->string('kode_rule', 10)->unique();
        $table->unsignedBigInteger('id_penyakit');
        $table->unsignedBigInteger('id_gejala');
        $table->tinyInteger('nilai_pakar');
        $table->decimal('nilai_cf', 3, 1);
        $table->timestamps();
        $table->foreign('id_penyakit')->references('id')->on('tbl_penyakit')->onDelete('cascade');
        $table->foreign('id_gejala')->references('id')->on('tbl_gejala')->onDelete('cascade');
    });

    Schema::create('tbl_solusi', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('id_penyakit');
        $table->text('solusi');
        $table->text('pencegahan')->nullable();
        $table->timestamps();
        $table->foreign('id_penyakit')->references('id')->on('tbl_penyakit')->onDelete('cascade');
    });

    Schema::create('tbl_konsultasi', function (Blueprint $table) {
        $table->id();
        $table->string('kode_konsultasi', 20)->unique();
        $table->unsignedBigInteger('user_id');
        $table->dateTime('tanggal')->useCurrent();
        $table->enum('status', ['selesai', 'tidak_terdeteksi'])->default('selesai');
        $table->timestamps();
    });

    Schema::create('tbl_konsultasi_gejala', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('id_konsultasi');
        $table->unsignedBigInteger('id_gejala');
        $table->decimal('cf_user', 3, 1)->default(1.0);
        $table->timestamp('created_at')->useCurrent();
        $table->foreign('id_konsultasi')->references('id')->on('tbl_konsultasi')->onDelete('cascade');
        $table->foreign('id_gejala')->references('id')->on('tbl_gejala')->onDelete('cascade');
    });

    Schema::create('tbl_hasil_diagnosa', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('id_konsultasi');
        $table->unsignedBigInteger('id_penyakit');
        $table->decimal('nilai_cf_akhir', 6, 4);
        $table->decimal('persentase', 5, 2);
        $table->tinyInteger('ranking');
        $table->timestamp('created_at')->useCurrent();
        $table->foreign('id_konsultasi')->references('id')->on('tbl_konsultasi')->onDelete('cascade');
        $table->foreign('id_penyakit')->references('id')->on('tbl_penyakit')->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::dropIfExists('tbl_hasil_diagnosa');
    Schema::dropIfExists('tbl_konsultasi_gejala');
    Schema::dropIfExists('tbl_konsultasi');
    Schema::dropIfExists('tbl_solusi');
    Schema::dropIfExists('tbl_rule');
}
};
