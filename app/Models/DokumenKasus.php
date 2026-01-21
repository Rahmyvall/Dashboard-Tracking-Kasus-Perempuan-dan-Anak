<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DokumenKasus extends Model
{
    use HasFactory;

    // Nama tabel (karena tidak jamak otomatis: dokumen_kasus)
    protected $table = 'dokumen_kasus';

    // Primary key
    protected $primaryKey = 'id';

    // Tipe primary key
    protected $keyType = 'int';

    // Auto increment
    public $incrementing = true;

    // Nonaktifkan timestamps default (created_at, updated_at)
    public $timestamps = false;

    // Kolom yang boleh diisi mass assignment
    protected $fillable = [
        'kasus_id',
        'nama_file',
        'path',
        'uploaded_at',
    ];

    // Cast tipe data
    protected $casts = [
        'uploaded_at' => 'datetime',
    ];

    /**
     * Relasi ke model Kasus
     * dokumen_kasus.kasus_id → kasus.id
     */
    public function kasus()
    {
        return $this->belongsTo(Kasus::class, 'kasus_id', 'id');
    }
}