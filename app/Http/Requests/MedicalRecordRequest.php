<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MedicalRecordRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'type' => 'required|in:vital_signs,medication,procedure,observation,diagnosis',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'vital_signs' => 'nullable|array',
            'vital_signs.temperature' => 'nullable|numeric|min:30|max:45',
            'vital_signs.heart_rate' => 'nullable|integer|min:30|max:200',
            'vital_signs.systolic' => 'nullable|integer|min:60|max:250',
            'vital_signs.diastolic' => 'nullable|integer|min:40|max:150',
            'vital_signs.oxygen_saturation' => 'nullable|integer|min:70|max:100',
            'medications' => 'nullable|array',
            'procedures' => 'nullable|array',
            'observations' => 'nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'type.required' => 'O tipo de registo é obrigatório.',
            'title.required' => 'O título é obrigatório.',
            'description.required' => 'A descrição é obrigatória.',
            'vital_signs.temperature.between' => 'A temperatura deve estar entre 30°C e 45°C.',
            'vital_signs.heart_rate.between' => 'A frequência cardíaca deve estar entre 30 e 200 bpm.',
        ];
    }
}
