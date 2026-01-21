<?php

namespace App\Models;

use App\Models\Kasus;
use App\Models\StatusKasus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use DateTimeInterface;

class TimelineKasus extends Model
{
    use HasFactory;

    protected $table = 'timeline_kasus';

    /**
     * Karena tabel tidak punya created_at dan updated_at
     */
    public $timestamps = false;

    /**
     * Mass assignment
     */
    protected $fillable = [
        'kasus_id',
        'status_id',
        'keterangan',
        'tanggal',
        'user_id',
    ];

    /**
     * Cast tipe data biar enak dipakai
     */
    protected $casts = [
        'id'        => 'integer',
        'kasus_id'  => 'integer',
        'status_id' => 'integer',
        'user_id'   => 'integer',
        'tanggal'   => 'datetime',
    ];

    /**
     * Format serialize date (opsional)
     */
    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    /* =========================
     * RELATIONSHIPS
     * ========================= */

    public function kasus()
    {
        return $this->belongsTo(Kasus::class, 'kasus_id');
    }

    public function status()
    {
        return $this->belongsTo(StatusKasus::class, 'status_id');
    }

    

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /* =========================
     * QUERY SCOPES
     * ========================= */

    public function scopeByKasus(Builder $query, int $kasusId): Builder
    {
        return $query->where('kasus_id', $kasusId);
    }

    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('tanggal');
    }

    public function scopeOldestFirst(Builder $query): Builder
    {
        return $query->orderBy('tanggal');
    }

    /* =========================
     * ACCESSORS (opsional)
     * ========================= */

    public function getTanggalFormatAttribute(): ?string
    {
        return $this->tanggal?->format('d-m-Y H:i');
    }

    public function getKeteranganSingkatAttribute(): ?string
    {
        if (!$this->keterangan) {
            return null;
        }

        return strlen($this->keterangan) > 80
            ? substr($this->keterangan, 0, 80) . '...'
            : $this->keterangan;
    }
}