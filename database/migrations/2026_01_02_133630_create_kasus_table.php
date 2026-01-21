<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kasus', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nomor_kasus', 50)->unique();
            $table->date('tanggal_lapor');
            $table->unsignedBigInteger('wilayah_id');
            $table->unsignedBigInteger('jenis_kekerasan_id');
            $table->unsignedBigInteger('status_id');
            $table->text('deskripsi')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('wilayah_id')
                  ->references('id')->on('wilayah')
                  ->onDelete('cascade');

            $table->foreign('jenis_kekerasan_id')
                  ->references('id')->on('jenis_kekerasan')
                  ->onDelete('cascade');

            $table->foreign('status_id')
                  ->references('id')->on('status_kasus')
                  ->onDelete('cascade');

            $table->foreign('created_by')
                  ->references('id')->on('users')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kasus');
    }
};