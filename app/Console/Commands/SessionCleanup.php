<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class SessionCleanup extends Command
{
    protected $signature = 'sessions:cleanup';
    protected $description = 'Clean up inactive user sessions';

    public function handle()
    {
        $this->info('Starting session cleanup...');

        // Find users inactive for more than 24 hours
        $inactiveUsers = User::where('last_activity', '<', Carbon::now()->subHours(24))
            ->whereNotNull('current_session_id')
            ->get();

        foreach ($inactiveUsers as $user) {
            // Clear session cache
            Cache::forget("user_session_{$user->id}");
            
            // Remove session file if exists
            if ($user->current_session_id) {
                $sessionPath = config('session.files') . '/' . $user->current_session_id;
                if (file_exists($sessionPath)) {
                    unlink($sessionPath);
                }
            }
            
            // Update user record
            $user->update([
                'current_session_id' => null
            ]);
            
            $this->info("Cleaned session for inactive user: {$user->name}");
        }

        // Clean up orphaned session cache entries
        $allUsers = User::pluck('id')->toArray();
        $sessionKeys = Cache::getRedis()->keys('*user_session_*');
        
        foreach ($sessionKeys as $key) {
            $userId = str_replace(['laravel_cache:', 'user_session_'], '', $key);
            if (!in_array($userId, $allUsers)) {
                Cache::forget("user_session_{$userId}");
                $this->info("Removed orphaned session cache for user ID: {$userId}");
            }
        }

        $this->info("Processed {$inactiveUsers->count()} inactive users");
        $this->info('Session cleanup completed!');
    }
}
