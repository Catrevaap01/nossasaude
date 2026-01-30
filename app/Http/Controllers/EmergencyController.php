<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Notification;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class EmergencyController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function report(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'emergency_type' => 'required|string',
            'description' => 'required|string'
        ]);

        $patient = Patient::findOrFail($request->patient_id);
        
        // Create emergency notification for all doctors and nurses
        $medicalStaff = User::whereIn('role', ['doctor', 'nurse'])
            ->where('is_active', true)
            ->get();

        foreach ($medicalStaff as $staff) {
            $this->notificationService->createCriticalAlert(
                $patient,
                "EMERGÊNCIA: {$request->emergency_type} - {$request->description}",
                [
                    'emergency_type' => $request->emergency_type,
                    'reported_by' => auth()->user()->name,
                    'reported_at' => now()
                ]
            );
        }

        // Log the emergency
        \Log::emergency("Emergency reported for patient {$patient->name} by " . auth()->user()->name, [
            'patient_id' => $patient->id,
            'emergency_type' => $request->emergency_type,
            'description' => $request->description,
            'reported_by' => auth()->id()
        ]);

        return response()->json(['success' => true]);
    }
}
