<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelaku extends Model
{
    use HasFactory;

    // Nama tabel (opsional, defaultnya plural dari nama model)
    protected $table = 'pelaku';

    // Primary key (opsional, default 'id')
    protected $primaryKey = 'id';

    // Jika primary key bukan auto-increment integer, bisa diubah:
    // public $incrementing = true;
    // protected $keyType = 'int';

    // Timestamps (created_at, updated_at)
    public $timestamps = true;

    // Mass assignable fields (fillable)
    protected $fillable = [
        'kasus_id',
        'nama',
        'jenis_kelamin',
        'umur',
        'hubungan_dengan_korban',
    ];

    // Cast data types jika perlu
    protected $casts = [
        'umur' => 'integer',
        'kasus_id' => 'integer',
    ];

    // Relasi ke tabel kasus (Many-to-One)
    public function kasus()
    {
        return $this->belongsTo(Kasus::class, 'kasus_id', 'id');
    }

    // Contoh accessor: tampilkan nama lengkap dengan jenis kelamin
    public function getNamaDenganGenderAttribute()
    {
        return $this->nama . ' (' . $this->jenis_kelamin . ')';
    }
}