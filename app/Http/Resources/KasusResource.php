<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KasusResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'nomor_kasus' => $this->nomor_kasus,
            'tanggal_lapor' => $this->tanggal_lapor,
            'wilayah' => [
                'id' => $this->wilayah->id,
                'provinsi' => $this->wilayah->provinsi,
                'kabupaten' => $this->wilayah->kabupaten,
                'kecamatan' => $this->wilayah->kecamatan,
                'desa' => $this->wilayah->desa,
            ],
            'jenis_kekerasan' => [
                'id' => $this->jenisKekerasan->id,
                'nama' => $this->jenisKekerasan->nama,
            ],
            'status' => [
                'id' => $this->status->id,
                'nama' => $this->status->nama,
            ],
            'deskripsi' => $this->deskripsi,
            'created_by' => [
                'id' => $this->createdBy->id,
                'name' => $this->createdBy->name,
            ],
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}