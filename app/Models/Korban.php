<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Korban extends Model
{
    use HasFactory;

    protected $table = 'korban';

    /**
     * Mass assignment
     */
    protected $fillable = [
        'kasus_id',
        'nama',
        'jenis_kelamin',
        'umur',
        'kategori',
        'alamat',
    ];

    /**
     * Casting
     */
    protected $casts = [
        'umur' => 'integer',
    ];

    /**
     * Relasi: Korban milik satu Kasus
     */
    public function kasus()
    {
        return $this->belongsTo(Kasus::class);
    }

    /**
     * Boot method
     * Mengatur kategori otomatis & validasi sebelum simpan
     */
    protected static function booted()
    {
        static::saving(function ($korban) {

            // Validasi jenis kelamin
            if (!in_array($korban->jenis_kelamin, ['Perempuan', 'Laki-laki'])) {
                throw new \InvalidArgumentException('Jenis kelamin tidak valid.');
            }

            // Tentukan kategori otomatis
            if ($korban->umur < 18) {
                $korban->kategori = 'Anak';
            } else {
                if ($korban->jenis_kelamin !== 'Perempuan') {
                    throw new \InvalidArgumentException(
                        'Kategori Perempuan hanya untuk umur >= 18 dan jenis kelamin Perempuan.'
                    );
                }
                $korban->kategori = 'Perempuan';
            }
        });
    }

    /**
     * Scope: Korban Anak
     */
    public function scopeAnak($query)
    {
        return $query->where('kategori', 'Anak');
    }

    /**
     * Scope: Korban Perempuan Dewasa
     */
    public function scopePerempuan($query)
    {
        return $query->where('kategori', 'Perempuan');
    }
}