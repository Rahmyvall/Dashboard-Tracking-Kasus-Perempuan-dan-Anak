<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Role extends Model
{
    use HasFactory;

    /**
     * Nama tabel (opsional, tapi jelas)
     */
    protected $table = 'roles';

    /**
     * Kolom yang boleh diisi (sesuai tabel)
     */
    protected $fillable = [
        'name',
    ];

    /**
     * Relasi: Role punya banyak User
     * roles.id -> users.role_id
     */
    public function users()
    {
        return $this->hasMany(User::class, 'role_id');
    }
}