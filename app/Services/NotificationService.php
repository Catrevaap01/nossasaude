<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class NotificationService
{
    public function createCriticalAlert(Patient $patient, string $message, array $data = []): Notification
    {
        return $this->createNotification([
            'patient_id' => $patient->id,
            'type' => 'critical',
            'title' => 'Alerta Crítico',
            'message' => $message,
            'priority' => 'critical',
            'data' => $data,
            // 'user_id' será preenchido automaticamente se faltar
        ]);
    }

    public function createMedicationReminder(Patient $patient, User $user, string $medication): Notification
    {
        return $this->createNotification([
            'user_id' => $user->id,
            'patient_id' => $patient->id,
            'type' => 'medication',
            'title' => 'Lembrete de Medicação',
            'message' => "Administrar medicação: {$medication}",
            'priority' => 'high',
        ]);
    }

    public function createShiftAlert(User $user, string $message): Notification
    {
        return $this->createNotification([
            'user_id' => $user->id,
            'type' => 'alert',
            'title' => 'Alerta de Turno',
            'message' => $message,
            'priority' => 'medium',
        ]);
    }

    private function createNotification(array $data): Notification
    {
        // Garante que o campo 'user_id' sempre estará presente
        if (!isset($data['user_id'])) {
            $data['user_id'] = Auth::id(); // ou auth()->id()
        }

        return Notification::create($data);
    }

    public function getUnreadForUser(User $user)
    {
        return Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
