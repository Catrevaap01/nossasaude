<?php

namespace App\Console\Commands;

use App\Models\Shift;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class ShiftCleanup extends Command
{
    protected $signature = 'shifts:cleanup';
    protected $description = 'Clean up expired shifts and force logout users with shifts over 12 hours';

    public function handle()
    {
        $this->info('Starting shift cleanup...');

        // Find shifts that have been active for more than 12 hours
        $expiredShifts = Shift::where('status', 'active')
            ->where('start_time', '<', Carbon::now()->subHours(12))
            ->with('user')
            ->get();

        foreach ($expiredShifts as $shift) {
            // End the shift
            $shift->update([
                'end_time' => now(),
                'status' => 'completed',
                'notes' => ($shift->notes ?? '') . ' [Turno finalizado automaticamente após 12 horas - ' . now()->format('d/m/Y H:i') . ']'
            ]);

            // Force logout the user by clearing their session
            if ($shift->user) {
                $cacheKey = "user_session_{$shift->user->id}";
                $sessionId = Cache::get($cacheKey);
                
                if ($sessionId) {
                    // Remove session file
                    $sessionPath = config('session.files') . '/' . $sessionId;
                    if (file_exists($sessionPath)) {
                        unlink($sessionPath);
                    }
                    
                    // Clear cache
                    Cache::forget($cacheKey);
                    
                    // Update user record
                    $shift->user->update([
                        'current_session_id' => null,
                        'last_activity' => now()
                    ]);
                }
            }

            $this->info("Ended expired shift for user: {$shift->user->name} (Duration: {$shift->duration} hours)");
        }

        // Clean up old completed shifts (older than 90 days)
        $oldShifts = Shift::where('status', 'completed')
            ->where('end_time', '<', Carbon::now()->subDays(90))
            ->count();

        Shift::where('status', 'completed')
            ->where('end_time', '<', Carbon::now()->subDays(90))
            ->delete();

        $this->info("Processed {$expiredShifts->count()} expired shifts");
        $this->info("Deleted {$oldShifts} old shift records");
        $this->info('Shift cleanup completed!');
    }
}
