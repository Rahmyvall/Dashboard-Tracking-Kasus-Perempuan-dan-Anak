<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePendampinganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kasus_id' => 'sometimes|required|exists:kasus,id',
            'jenis_pendampingan' => 'sometimes|required|in:Psikologis,Hukum,Medis,Sosial',
            'petugas_id' => 'sometimes|required|exists:users,id',
            'catatan' => 'nullable|string',
            'tanggal' => 'sometimes|required|date',
        ];
    }
}