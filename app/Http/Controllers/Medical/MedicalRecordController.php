<?php

namespace App\Http\Controllers\Medical;

use App\Http\Controllers\Controller;
use App\Http\Requests\MedicalRecordRequest;
use App\Models\Patient;
use App\Models\MedicalRecord;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class MedicalRecordController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function create(Patient $patient)
    {
        return view('medical.records.create', compact('patient'));
    }

    public function store(MedicalRecordRequest $request, Patient $patient)
    {
        $record = $patient->medicalRecords()->create([
            ...$request->validated(),
            'created_by' => auth()->id(),
            'recorded_at' => now(),
        ]);

        // Check for critical values and create notifications
        $this->checkCriticalValues($record);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'record' => $record]);
        }

        return redirect()->route('patients.show', $patient)
            ->with('success', 'Registo médico adicionado com sucesso!');
    }

    public function edit(Patient $patient, MedicalRecord $record)
    {
        return view('medical.records.edit', compact('patient', 'record'));
    }

    public function update(MedicalRecordRequest $request, Patient $patient, MedicalRecord $record)
    {
        $record->update($request->validated());

        return redirect()->route('patients.show', $patient)
            ->with('success', 'Registo médico atualizado!');
    }

    public function destroy(Patient $patient, MedicalRecord $record)
    {
        $record->delete();

        return redirect()->route('patients.show', $patient)
            ->with('success', 'Registo médico removido!');
    }

    private function checkCriticalValues(MedicalRecord $record)
    {
        if ($record->type === 'vital_signs' && $record->vital_signs) {
            $vitals = $record->vital_signs;
            
            // Check for critical blood pressure
            if (isset($vitals['systolic']) && ($vitals['systolic'] > 180 || $vitals['systolic'] < 90)) {
                $this->notificationService->createCriticalAlert(
                    $record->patient,
                    "Pressão arterial crítica: {$vitals['systolic']}/{$vitals['diastolic']} mmHg"
                );
            }
            
            // Check for critical heart rate
            if (isset($vitals['heart_rate']) && ($vitals['heart_rate'] > 120 || $vitals['heart_rate'] < 50)) {
                $this->notificationService->createCriticalAlert(
                    $record->patient,
                    "Frequência cardíaca crítica: {$vitals['heart_rate']} bpm"
                );
            }
        }
    }
}
