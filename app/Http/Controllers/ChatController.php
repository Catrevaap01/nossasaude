<?php

namespace App\Http\Controllers;

use App\Models\ChatRoom;
use App\Models\Patient;
use App\Services\ChatService;
use App\Services\QRCodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    protected $chatService;
    protected $qrCodeService;

    public function __construct(ChatService $chatService, QRCodeService $qrCodeService)
    {
        $this->chatService = $chatService;
        $this->qrCodeService = $qrCodeService;
    }

    public function accessViaQR(string $code)
    {
        $patient = $this->qrCodeService->validateCode($code);

        if (!$patient) {
            return view('chat.invalid-qr');
        }

        // Create or get existing chat room
        $chatRoom = $this->chatService->createChatRoom($patient);

        return redirect()->route('chat.patient', ['token' => $chatRoom->session_token]);
    }

    public function patientChat(string $token)
    {
        $chatRoom = ChatRoom::with(['patient', 'medicalStaff', 'messages.sender'])
            ->where('session_token', $token)
            ->firstOrFail();

        // Mark staff messages as read
        $this->chatService->markMessagesAsRead($chatRoom, 'patient');

        return view('chat.patient', compact('chatRoom'));
    }

    public function staffDashboard()
    {
        $this->middleware('auth');
        
        $waitingRooms = $this->chatService->getWaitingChatRooms();
        $myActiveRooms = $this->chatService->getActiveChatRoomsForStaff(Auth::user());

        return view('chat.staff-dashboard', compact('waitingRooms', 'myActiveRooms'));
    }

    public function staffChat(ChatRoom $chatRoom)
    {
        $this->middleware('auth');
        
        // Assign staff to room if not assigned
        if (!$chatRoom->medical_staff_id && $chatRoom->status === 'waiting') {
            $chatRoom = $this->chatService->assignStaffToChatRoom($chatRoom, Auth::user());
        }

        // Check if current user is assigned to this room
        if ($chatRoom->medical_staff_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403, 'Não autorizado para esta conversa');
        }

        $chatRoom->load(['patient', 'messages.sender']);
        
        // Mark patient messages as read
        $this->chatService->markMessagesAsRead($chatRoom, 'staff');

        return view('chat.staff', compact('chatRoom'));
    }

    public function sendMessage(Request $request, ChatRoom $chatRoom)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'sender_type' => 'required|in:patient,staff',
        ]);

        $senderId = $request->sender_type === 'staff' ? Auth::id() : $chatRoom->patient_id;
        
        // Verify authorization
        if ($request->sender_type === 'staff' && !Auth::check()) {
            return response()->json(['error' => 'Não autorizado'], 403);
        }

        $message = $this->chatService->sendMessage(
            $chatRoom,
            $request->sender_type,
            $senderId,
            $request->message
        );

        return response()->json([
            'success' => true,
            'message' => [
                'id' => $message->id,
                'message' => $message->message,
                'sender_type' => $message->sender_type,
                'sender_name' => $message->sender_name,
                'created_at' => $message->created_at->format('H:i'),
            ]
        ]);
    }

    public function getMessages(ChatRoom $chatRoom)
    {
        $messages = $chatRoom->messages()
            ->with('sender')
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get()
            ->reverse()
            ->values();

        return response()->json([
            'messages' => $messages->map(function($message) {
                return [
                    'id' => $message->id,
                    'message' => $message->message,
                    'sender_type' => $message->sender_type,
                    'sender_name' => $message->sender_name,
                    'message_type' => $message->message_type,
                    'created_at' => $message->created_at->format('H:i'),
                    'is_read' => $message->is_read,
                ];
            })
        ]);
    }

    public function endChat(ChatRoom $chatRoom)
    {
        $this->middleware('auth');
        
        if ($chatRoom->medical_staff_id !== Auth::id() && !Auth::user()->isAdmin()) {
            return response()->json(['error' => 'Não autorizado'], 403);
        }

        $this->chatService->endChatRoom($chatRoom);

        return response()->json(['success' => true]);
    }

    public function assignToMe(ChatRoom $chatRoom)
    {
        $this->middleware('auth');
        
        if ($chatRoom->status !== 'waiting') {
            return response()->json(['error' => 'Chat não está disponível'], 400);
        }

        $chatRoom = $this->chatService->assignStaffToChatRoom($chatRoom, Auth::user());

        return response()->json([
            'success' => true,
            'redirect' => route('chat.staff', $chatRoom)
        ]);
    }
}
