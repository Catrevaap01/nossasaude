<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ShiftRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'department' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'patient_ids' => 'nullable|array',
            'patient_ids.*' => 'exists:patients,id',
        ];
    }

    public function messages()
    {
        return [
            'department.required' => 'O departamento é obrigatório.',
            'patient_ids.*.exists' => 'Um ou mais pacientes selecionados não existem.',
        ];
    }
}
