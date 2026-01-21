<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTimelineKasusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // kalau mau role-based, bisa diatur
    }

    public function rules(): array
    {
        return [
            'kasus_id'   => 'required|integer|exists:kasus,id',
            'status_id'  => 'required|integer|exists:status_kasus,id',
            'keterangan' => 'nullable|string',
            'tanggal'    => 'nullable|date', // optional, bisa otomatis
        ];
    }
}