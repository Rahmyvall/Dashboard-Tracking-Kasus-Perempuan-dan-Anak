<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTimelineKasusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kasus_id'   => 'sometimes|required|integer|exists:kasus,id',
            'status_id'  => 'sometimes|required|integer|exists:status_kasus,id',
            'keterangan' => 'sometimes|nullable|string',
            'tanggal'    => 'sometimes|nullable|date',
        ];
    }
}