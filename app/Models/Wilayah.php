<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wilayah extends Model
{
    use HasFactory;

    /**
     * Nama tabel (opsional jika sama dengan plural Laravel)
     */
    protected $table = 'wilayah';

    /**
     * Primary key
     */
    protected $primaryKey = 'id';

    /**
     * Auto increment
     */
    public $incrementing = true;

    /**
     * Tipe primary key
     */
    protected $keyType = 'int';

    /**
     * Timestamp aktif
     */
    public $timestamps = true;

    /**
     * Kolom yang boleh diisi (mass assignment)
     */
    protected $fillable = [
        'provinsi',
        'kabupaten',
        'kecamatan',
        'desa'
    ];

    /**
     * Casting tipe data
     */
    protected $casts = [
        'id' => 'integer',
    ];

    /**
     * Scope filter provinsi
     */
    public function scopeProvinsi($query, $provinsi)
    {
        return $query->where('provinsi', $provinsi);
    }

    /**
     * Scope filter kabupaten
     */
    public function scopeKabupaten($query, $kabupaten)
    {
        return $query->where('kabupaten', $kabupaten);
    }

    /**
     * Scope filter kecamatan
     */
    public function scopeKecamatan($query, $kecamatan)
    {
        return $query->where('kecamatan', $kecamatan);
    }
}