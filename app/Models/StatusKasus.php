<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatusKasus extends Model
{
    use HasFactory;

    /**
     * Nama tabel (karena tidak plural default Laravel)
     */
    protected $table = 'status_kasus';

    /**
     * Kolom yang boleh diisi (mass assignment)
     */
    protected $fillable = [
        'nama',
        'urutan',
    ];

    /**
     * Tipe data casting
     */
    protected $casts = [
        'urutan' => 'integer',
    ];

    /**
     * Scope untuk urutan naik
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('urutan', 'asc');
    }

    /**
     * Hook untuk mengisi urutan otomatis
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($statusKasus) {
            if (empty($statusKasus->urutan)) {
                // Ambil urutan terakhir
                $lastUrutan = StatusKasus::max('urutan') ?? 0;
                $statusKasus->urutan = $lastUrutan + 1;
            }
        });
    }

    /**
     * Contoh relasi (jika ada tabel kasus)
     * Sesuaikan nama model & foreign key
     */
    public function kasus()
    {
        // periksa nama kolom foreign key
        return $this->hasMany(Kasus::class, 'status_id'); // <-- pastikan ini sesuai nama kolom di tabel kasus
    }
}