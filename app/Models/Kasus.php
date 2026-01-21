<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kasus extends Model
{
    use HasFactory;

    // Nama tabel yang benar
    protected $table = 'kasus';

    protected $fillable = [
        'nomor_kasus',
        'tanggal_lapor',
        'wilayah_id',
        'jenis_kekerasan_id',
        'status_id',
        'deskripsi',
        'created_by',
    ];

    protected $casts = [
        'tanggal_lapor' => 'date',
    ];

    public function status()
    {
        return $this->belongsTo(StatusKasus::class, 'status_id');
    }

    public function jenisKekerasan()
    {
        return $this->belongsTo(JenisKekerasan::class, 'jenis_kekerasan_id');
    }

    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class, 'wilayah_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function pendampingan()
    {
        return $this->hasMany(Pendampingan::class, 'kasus_id');
    }

    public function dokumenKasus()
    {
        return $this->hasMany(DokumenKasus::class, 'kasus_id', 'id');
    }

    public function pelaku()
    {
        return $this->hasMany(Pelaku::class);
    }
}