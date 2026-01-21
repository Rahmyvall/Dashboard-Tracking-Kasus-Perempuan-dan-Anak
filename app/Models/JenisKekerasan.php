<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisKekerasan extends Model
{
    use HasFactory;

    /**
     * Nama tabel (opsional jika sesuai konvensi)
     */
    protected $table = 'jenis_kekerasan';

    /**
     * Primary key
     */
    protected $primaryKey = 'id';

    /**
     * Tipe primary key
     */
    protected $keyType = 'int';

    /**
     * Auto increment
     */
    public $incrementing = true;

    /**
     * Timestamp aktif
     */
    public $timestamps = true;

    /**
     * Kolom yang boleh diisi (mass assignment)
     */
    protected $fillable = [
        'nama',
        'kategori',
    ];

    /**
     * Nilai ENUM kategori
     * (opsional, untuk validasi/logika)
     */
    public const KATEGORI_PEREMPUAN = 'Perempuan';
    public const KATEGORI_ANAK = 'Anak';
    public const KATEGORI_PEREMPUAN_ANAK = 'Perempuan & Anak';

    /**
     * Scope: filter berdasarkan kategori
     */
    public function scopeKategori($query, $kategori)
    {
        return $query->where('kategori', $kategori);
    }
    // app/Models/JenisKekerasan.php
    public function kasus()
    {
        return $this->hasMany(Kasus::class, 'jenis_kekerasan_id'); // sesuai kolom di tabel kasus
    }
}