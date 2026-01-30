<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PatientRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $patientId = $this->route('patient') ? $this->route('patient')->id : null;

        return [
            'name' => 'required|string|max:255',
            'birth_date' => 'required|date|before:today',
            'gender' => 'required|in:male,female,other',
            'document_number' => 'required|string|unique:patients,document_number,' . $patientId,
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'emergency_contact' => 'nullable|string|max:255',
            'allergies' => 'nullable|array',
            'medical_history' => 'nullable|string',
            'admission_date' => 'required|date',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'O nome é obrigatório.',
            'birth_date.required' => 'A data de nascimento é obrigatória.',
            'birth_date.before' => 'A data de nascimento deve ser anterior a hoje.',
            'gender.required' => 'O género é obrigatório.',
            'document_number.required' => 'O número do documento é obrigatório.',
            'document_number.unique' => 'Este número de documento já está registado.',
            'admission_date.required' => 'A data de admissão é obrigatória.',
        ];
    }
}
