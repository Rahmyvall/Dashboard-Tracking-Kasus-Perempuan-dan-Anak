<?php 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePelakuTable extends Migration
{
    public function up()
    {
        Schema::create('pelaku', function (Blueprint $table) {
            $table->bigIncrements('id'); // BIGINT AUTO_INCREMENT PRIMARY KEY
            $table->unsignedBigInteger('kasus_id'); // BIGINT
            $table->string('nama', 100); // VARCHAR(100)
            $table->enum('jenis_kelamin', ['Perempuan', 'Laki-laki']); // ENUM
            $table->integer('umur'); // INT
            $table->string('hubungan_dengan_korban', 100); // VARCHAR(100)
            $table->timestamps(); // optional: created_at & updated_at

            // Foreign key
            $table->foreign('kasus_id')->references('id')->on('kasus')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('pelaku');
    }
}