<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogAktivitas extends Model
{
    use HasFactory;

    // Nama tabel (karena tidak mengikuti konvensi plural Laravel)
    protected $table = 'log_aktivitas';

    // Primary key
    protected $primaryKey = 'id';

    // Karena hanya ada created_at (tidak ada updated_at)
    public $timestamps = false;

    // Kolom yang boleh diisi mass assignment
    protected $fillable = [
        'user_id',
        'aktivitas',
        'created_at',
    ];

    /**
     * Relasi ke tabel users
     * log_aktivitas.user_id -> users.id
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}