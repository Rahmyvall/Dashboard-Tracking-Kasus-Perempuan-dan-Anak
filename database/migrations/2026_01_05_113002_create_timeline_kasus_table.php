<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('timeline_kasus', function (Blueprint $table) {
            $table->id(); // BIGINT AUTO_INCREMENT PRIMARY KEY

            $table->unsignedBigInteger('kasus_id')->nullable();
            $table->unsignedBigInteger('status_id')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamp('tanggal')->useCurrent();
            $table->unsignedBigInteger('user_id')->nullable();

            // Foreign Keys
            $table->foreign('kasus_id')
                  ->references('id')
                  ->on('kasus')
                  ->onDelete('cascade');

            $table->foreign('status_id')
                  ->references('id')
                  ->on('status_kasus')
                  ->onDelete('cascade');

            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('timeline_kasus');
    }
};