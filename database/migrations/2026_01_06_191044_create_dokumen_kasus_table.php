<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('dokumen_kasus', function (Blueprint $table) {
            $table->id(); // BIGINT AUTO_INCREMENT PRIMARY KEY
            $table->unsignedBigInteger('kasus_id');
            $table->string('nama_file', 255);
            $table->string('path', 255);
            $table->timestamp('uploaded_at')->useCurrent();

            $table->foreign('kasus_id')
                  ->references('id')
                  ->on('kasus')
                  ->onDelete('cascade'); // opsional tapi direkomendasikan
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_kasus');
    }
};