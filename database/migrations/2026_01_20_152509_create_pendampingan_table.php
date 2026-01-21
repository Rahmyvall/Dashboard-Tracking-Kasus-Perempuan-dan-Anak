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
        Schema::create('pendampingan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kasus_id');
            $table->enum('jenis_pendampingan', [
                'Psikologis',
                'Hukum',
                'Medis',
                'Sosial'
            ]);
            $table->unsignedBigInteger('petugas_id');
            $table->text('catatan')->nullable();
            $table->date('tanggal');
            $table->timestamps();

            $table->foreign('kasus_id')
                ->references('id')
                ->on('kasus')
                ->onDelete('cascade');

            $table->foreign('petugas_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendampingan');
    }
};