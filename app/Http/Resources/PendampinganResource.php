<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PendampinganResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kasus_id' => $this->kasus_id,
            'jenis_pendampingan' => $this->jenis_pendampingan,
            'petugas_id' => $this->petugas_id,
            'catatan' => $this->catatan,
            'tanggal' => optional($this->tanggal)->format('Y-m-d'),

            // relasi (opsional tampil)
            'kasus' => $this->whenLoaded('kasus', function () {
                return [
                    'id' => $this->kasus->id,
                    // tambahkan field lain kalau ada: nomor_kasus/judul/dll
                ];
            }),
            'petugas' => $this->whenLoaded('petugas', function () {
                return [
                    'id' => $this->petugas->id,
                    'name' => $this->petugas->name ?? null,
                    'email' => $this->petugas->email ?? null,
                ];
            }),

            'created_at' => optional($this->created_at)->toISOString(),
            'updated_at' => optional($this->updated_at)->toISOString(),
        ];
    }
}