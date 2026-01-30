<?php

namespace App\Services;

use App\Models\Shift;
use App\Models\User;

class ShiftManagementService
{
    public function startShift(User $user, array $data): Shift
    {
        // End any active shift first
        $this->endActiveShift($user);

        return Shift::create([
            'user_id' => $user->id,
            'start_time' => now(),
            'department' => $data['department'],
            'notes' => $data['notes'] ?? null,
            'status' => 'active',
        ]);
    }

    public function endShift(Shift $shift): void
    {
        $shift->update([
            'end_time' => now(),
            'status' => 'completed',
        ]);
    }

    public function endActiveShift(User $user): void
    {
        $activeShift = Shift::where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

        if ($activeShift) {
            $this->endShift($activeShift);
        }
    }

    public function getActiveShift(User $user): ?Shift
    {
        return Shift::where('user_id', $user->id)
            ->where('status', 'active')
            ->first();
    }

    public function getShiftHistory(User $user, int $limit = 10)
    {
        return Shift::where('user_id', $user->id)
            ->with('patients')
            ->orderBy('start_time', 'desc')
            ->limit($limit)
            ->get();
    }
}
