<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TimelineKasusResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'        => $this->id,
            'kasus_id'  => $this->kasus_id,
            'status_id' => $this->status_id,
            'keterangan'=> $this->keterangan,
            'tanggal'   => optional($this->tanggal)->format('Y-m-d H:i:s'),
            'user_id'   => $this->user_id,

            // relasi (muncul kalau di-load via with())
            'kasus' => $this->whenLoaded('kasus', function () {
                return [
                    'id'          => $this->kasus->id,
                    'nomor_kasus' => $this->kasus->nomor_kasus ?? null,
                ];
            }),
            'status' => $this->whenLoaded('status', function () {
                return [
                    'id'         => $this->status->id,
                    'nama_status'=> $this->status->nama_status ?? null,
                ];
            }),
            'user' => $this->whenLoaded('user', function () {
                return [
                    'id'    => $this->user->id,
                    'name'  => $this->user->name ?? null,
                    'email' => $this->user->email ?? null,
                ];
            }),
        ];
    }
}