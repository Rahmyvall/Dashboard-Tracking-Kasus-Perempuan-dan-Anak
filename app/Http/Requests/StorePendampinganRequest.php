<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePendampinganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // kalau pakai policy, ganti sesuai kebutuhan
    }

    public function rules(): array
    {
        return [
            'kasus_id' => 'required|exists:kasus,id',
            'jenis_pendampingan' => 'required|in:Psikologis,Hukum,Medis,Sosial',
            'petugas_id' => 'required|exists:users,id',
            'catatan' => 'nullable|string',
            'tanggal' => 'required|date',
        ];
    }
}