<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('korban', function (Blueprint $table) {
            $table->id();

            $table->string('kategori');        // 'Anak' / 'Perempuan' / dll
            $table->unsignedInteger('umur');
            $table->string('jenis_kelamin');   // 'Perempuan' / 'Laki-laki' / dll

            $table->timestamps();
        });

        $driver = DB::getDriverName();

        // SQLite: tidak bisa ALTER TABLE ADD CONSTRAINT => pakai TRIGGER
        if ($driver === 'sqlite') {
            // Trigger untuk INSERT
            DB::statement("
                CREATE TRIGGER korban_chk_insert
                BEFORE INSERT ON korban
                FOR EACH ROW
                WHEN NOT (
                    (NEW.kategori = 'Anak' AND NEW.umur < 18)
                    OR
                    (NEW.kategori = 'Perempuan' AND NEW.umur >= 18 AND NEW.jenis_kelamin = 'Perempuan')
                )
                BEGIN
                    SELECT RAISE(ABORT, 'Invalid kategori/umur/jenis_kelamin rule');
                END;
            ");

            // Trigger untuk UPDATE
            DB::statement("
                CREATE TRIGGER korban_chk_update
                BEFORE UPDATE ON korban
                FOR EACH ROW
                WHEN NOT (
                    (NEW.kategori = 'Anak' AND NEW.umur < 18)
                    OR
                    (NEW.kategori = 'Perempuan' AND NEW.umur >= 18 AND NEW.jenis_kelamin = 'Perempuan')
                )
                BEGIN
                    SELECT RAISE(ABORT, 'Invalid kategori/umur/jenis_kelamin rule');
                END;
            ");
        } else {
            // MySQL/Postgres: boleh pakai CHECK constraint (tergantung versi MySQL)
            DB::statement("
                ALTER TABLE korban
                ADD CONSTRAINT chk_kategori_korban
                CHECK (
                    (kategori = 'Anak' AND umur < 18)
                    OR
                    (kategori = 'Perempuan' AND umur >= 18 AND jenis_kelamin = 'Perempuan')
                )
            ");
        }
    }

    public function down(): void
    {
        // Drop trigger dulu untuk SQLite
        if (DB::getDriverName() === 'sqlite') {
            DB::statement("DROP TRIGGER IF EXISTS korban_chk_insert");
            DB::statement("DROP TRIGGER IF EXISTS korban_chk_update");
        }

        Schema::dropIfExists('korban');
    }
};