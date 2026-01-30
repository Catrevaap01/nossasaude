<?php

namespace App\Services;

use App\Models\ChatRoom;
use App\Models\ChatMessage;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Support\Str;

class ChatService
{
    public function createChatRoom(Patient $patient, string $subject = null, string $priority = 'medium'): ChatRoom
    {
        // Check if patient already has an active chat room
        $existingRoom = ChatRoom::where('patient_id', $patient->id)
            ->where('status', 'waiting')
            ->orWhere('status', 'active')
            ->first();

        if ($existingRoom) {
            return $existingRoom;
        }

        return ChatRoom::create([
            'patient_id' => $patient->id,
            'subject' => $subject ?: 'Consulta via QR Code',
            'priority' => $priority,
            'session_token' => Str::random(32),
            'status' => 'waiting',
        ]);
    }

    public function assignStaffToChatRoom(ChatRoom $chatRoom, User $staff): ChatRoom
    {
        $chatRoom->update([
            'medical_staff_id' => $staff->id,
            'status' => 'active',
            'started_at' => now(),
        ]);

        // Send system message
        $this->sendSystemMessage($chatRoom, "{$staff->name} entrou na conversa");

        return $chatRoom;
    }

    public function sendMessage(ChatRoom $chatRoom, string $senderType, int $senderId, string $message, string $messageType = 'text'): ChatMessage
    {
        return ChatMessage::create([
            'chat_room_id' => $chatRoom->id,
            'sender_type' => $senderType,
            'sender_id' => $senderId,
            'message' => $message,
            'message_type' => $messageType,
        ]);
    }

    public function sendSystemMessage(ChatRoom $chatRoom, string $message): ChatMessage
    {
        return ChatMessage::create([
            'chat_room_id' => $chatRoom->id,
            'sender_type' => 'staff',
            'sender_id' => 0, // System user
            'message' => $message,
            'message_type' => 'system',
            'is_read' => true,
        ]);
    }

    public function endChatRoom(ChatRoom $chatRoom): ChatRoom
    {
        $chatRoom->update([
            'status' => 'ended',
            'ended_at' => now(),
        ]);

        $this->sendSystemMessage($chatRoom, 'Conversa finalizada');

        return $chatRoom;
    }

    public function getAvailableStaff(): \Illuminate\Database\Eloquent\Collection
    {
        return User::whereIn('role', ['doctor', 'nurse'])
            ->where('is_active', true)
            ->whereHas('shifts', function($query) {
                $query->where('status', 'active');
            })
            ->get();
    }

    public function getWaitingChatRooms(): \Illuminate\Database\Eloquent\Collection
    {
        return ChatRoom::with(['patient', 'messages'])
            ->where('status', 'waiting')
            ->orderBy('priority', 'desc')
            ->orderBy('created_at', 'asc')
            ->get();
    }

    public function getActiveChatRoomsForStaff(User $staff): \Illuminate\Database\Eloquent\Collection
    {
        return ChatRoom::with(['patient', 'messages'])
            ->where('medical_staff_id', $staff->id)
            ->where('status', 'active')
            ->orderBy('updated_at', 'desc')
            ->get();
    }

    public function markMessagesAsRead(ChatRoom $chatRoom, string $readerType): void
    {
        $query = $chatRoom->messages()->where('is_read', false);
        
        if ($readerType === 'staff') {
            $query->where('sender_type', 'patient');
        } else {
            $query->where('sender_type', 'staff');
        }
        
        $query->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }
}
