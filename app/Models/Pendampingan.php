<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendampingan extends Model
{
    use HasFactory;

    protected $table = 'pendampingan';

    protected $fillable = [
        'kasus_id',
        'jenis_pendampingan',
        'petugas_id',
        'catatan',
        'tanggal',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    /* =====================
     |  RELATIONSHIPS
     ===================== */

    // Pendampingan milik satu kasus
    public function kasus()
    {
        return $this->belongsTo(Kasus::class, 'kasus_id');
    }

    // Pendampingan dilakukan oleh satu petugas (user)
    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}