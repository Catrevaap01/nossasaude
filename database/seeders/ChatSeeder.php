<?php

namespace Database\Seeders;

use App\Models\ChatRoom;
use App\Models\ChatMessage;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ChatSeeder extends Seeder
{
    public function run()
    {
        $patients = Patient::limit(3)->get();
        $staff = User::whereIn('role', ['doctor', 'nurse'])->get();

        foreach ($patients as $index => $patient) {
            // Create a chat room
            $chatRoom = ChatRoom::create([
                'patient_id' => $patient->id,
                'medical_staff_id' => $index < 2 ? $staff->random()->id : null,
                'status' => $index < 2 ? 'active' : 'waiting',
                'priority' => ['medium', 'high', 'urgent'][array_rand(['medium', 'high', 'urgent'])],
                'subject' => 'Consulta via QR Code',
                'session_token' => Str::random(32),
                'started_at' => $index < 2 ? now()->subMinutes(rand(5, 60)) : null,
            ]);

            // Add some messages
            if ($chatRoom->status === 'active') {
                // System message
                ChatMessage::create([
                    'chat_room_id' => $chatRoom->id,
                    'sender_type' => 'staff',
                    'sender_id' => 0,
                    'message' => "{$chatRoom->medicalStaff->name} entrou na conversa",
                    'message_type' => 'system',
                    'is_read' => true,
                ]);

                // Patient message
                ChatMessage::create([
                    'chat_room_id' => $chatRoom->id,
                    'sender_type' => 'patient',
                    'sender_id' => $patient->id,
                    'message' => 'Olá, estou com dores no peito e falta de ar. Podem ajudar-me?',
                    'created_at' => now()->subMinutes(rand(1, 30)),
                ]);

                // Staff response
                ChatMessage::create([
                    'chat_room_id' => $chatRoom->id,
                    'sender_type' => 'staff',
                    'sender_id' => $chatRoom->medical_staff_id,
                    'message' => 'Olá! Vou ajudá-lo. Pode descrever melhor quando começaram esses sintomas?',
                    'created_at' => now()->subMinutes(rand(1, 25)),
                ]);

                // Another patient message
                ChatMessage::create([
                    'chat_room_id' => $chatRoom->id,
                    'sender_type' => 'patient',
                    'sender_id' => $patient->id,
                    'message' => 'Começou há cerca de 2 horas, depois do almoço. A dor é no centro do peito.',
                    'created_at' => now()->subMinutes(rand(1, 20)),
                ]);
            } else {
                // Waiting room - just patient message
                ChatMessage::create([
                    'chat_room_id' => $chatRoom->id,
                    'sender_type' => 'patient',
                    'sender_id' => $patient->id,
                    'message' => 'Preciso de ajuda médica urgente. Alguém pode falar comigo?',
                    'created_at' => now()->subMinutes(rand(1, 10)),
                ]);
            }
        }
    }
}
