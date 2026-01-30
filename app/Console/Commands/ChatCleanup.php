<?php

namespace App\Console\Commands;

use App\Models\ChatRoom;
use App\Models\ChatMessage;
use Illuminate\Console\Command;
use Carbon\Carbon;

class ChatCleanup extends Command
{
    protected $signature = 'chat:cleanup';
    protected $description = 'Clean up old chat rooms and messages';

    public function handle()
    {
        $this->info('Starting chat cleanup...');

        // End inactive chat rooms (no messages for 30 minutes)
        $inactiveRooms = ChatRoom::where('status', 'active')
            ->whereDoesntHave('messages', function($query) {
                $query->where('created_at', '>', Carbon::now()->subMinutes(30));
            })
            ->get();

        foreach ($inactiveRooms as $room) {
            $room->update([
                'status' => 'ended',
                'ended_at' => now(),
            ]);
            
            ChatMessage::create([
                'chat_room_id' => $room->id,
                'sender_type' => 'staff',
                'sender_id' => 0,
                'message' => 'Chat finalizado automaticamente por inatividade',
                'message_type' => 'system',
                'is_read' => true,
            ]);
        }

        $this->info("Ended {$inactiveRooms->count()} inactive chat rooms");

        // Delete old ended chat rooms (older than 30 days)
        $oldRooms = ChatRoom::where('status', 'ended')
            ->where('ended_at', '<', Carbon::now()->subDays(30))
            ->count();

        ChatRoom::where('status', 'ended')
            ->where('ended_at', '<', Carbon::now()->subDays(30))
            ->delete();

        $this->info("Deleted {$oldRooms} old chat rooms");

        $this->info('Chat cleanup completed!');
    }
}
