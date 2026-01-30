<?php

namespace App\Http\Controllers\Medical;

use App\Http\Controllers\Controller;
use App\Http\Requests\ShiftRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\Shift;
use App\Models\Patient;
use Illuminate\Http\Request;
use App\Services\ShiftManagementService;

class ShiftController extends Controller
{
    protected $shiftService;

    public function __construct(ShiftManagementService $shiftService)
    {
        $this->shiftService = $shiftService;
    }

    // Lista os turnos do usuário logado
    public function index()
    {
        $userId = auth()->id();

        $shifts = Shift::with(['user', 'patients'])
            ->where('user_id', $userId)
            ->orderBy('start_time', 'desc')
            ->paginate(15);

        $activeShift = Shift::where('user_id', $userId)
            ->where('status', 'active')
            ->first();

        return view('medical.shifts.index', compact('shifts', 'activeShift'));
    }

    // Exibe a página para forçar o início de um turno
    public function forceStart()
    {
        $userId = auth()->id();

        $activeShift = Shift::where('user_id', $userId)
            ->where('status', 'active')
            ->first();

        if ($activeShift) {
            return redirect()->route('dashboard')
                ->with('info', 'Já tem um turno ativo.');
        }

        return view('medical.shifts.force-start');
    }

    // Cria um novo turno e associa pacientes ao turno
    public function store(ShiftRequest $request)
    {
        $user = auth()->user();

        // Finaliza qualquer turno ativo antes de criar um novo
        $this->shiftService->endActiveShift($user);

        // Cria o turno
        $shift = Shift::create([
            'user_id' => $user->id,
            'start_time' => now(),
            'department' => $request->department,
            'notes' => $request->notes,
            'status' => 'active',
        ]);

        // Associa pacientes na tabela pivot com o user_id para filtragem
        if ($request->filled('patient_ids')) {
            // Para evitar múltiplos inserts separados, attach pode receber array associativo
            $attachData = [];
            foreach ($request->patient_ids as $patientId) {
                $attachData[$patientId] = ['user_id' => $user->id];
            }
            $shift->patients()->attach($attachData);
        }

        \Log::info("Shift started for user {$user->id}", [
            'shift_id' => $shift->id,
            'department' => $shift->department,
            'start_time' => $shift->start_time
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'redirect' => route('dashboard')
            ]);
        }

        return redirect()->route('dashboard')
            ->with('success', 'Turno iniciado com sucesso!');
    }

    // Exibe detalhes de um turno específico

    public function show($id)
{
    // Corrigido: primeiro pega o turno
    $shift = Shift::with(['user', 'patients'])->findOrFail($id);

    // Agora sim podemos acessar o user responsável pelo turno
    $user = $shift->user;

    // Todos os turnos desse usuário
    $userShifts = $user->shifts;

    // Todos os pacientes desses turnos
   $userPatients = Patient::whereHas('shifts', function ($query) use ($userShifts) {
    $query->whereIn('shifts.id', $userShifts->pluck('id'));
})->get();

    return view('medical.shifts.show', compact('shift', 'userPatients'));
}

    // Finaliza o turno ativo do usuário logado
    public function endShift(Shift $shift)
    {
        if ($shift->user_id !== auth()->id()) {
            abort(403, 'Não autorizado');
        }

        $this->shiftService->endShift($shift);

        \Log::info("Shift ended for user " . auth()->id(), [
            'shift_id' => $shift->id,
            'duration' => $shift->duration,
            'end_time' => $shift->end_time
        ]);

        return redirect()->route('shifts.force-start')
            ->with('success', 'Turno finalizado! Deve iniciar um novo turno para continuar.');
    }

    // Força o fim do turno e encerra a sessão do usuário
    public function forceEnd(Request $request)
    {
        $activeShift = Shift::where('user_id', auth()->id())
            ->where('status', 'active')
            ->first();

        if ($activeShift) {
            $this->shiftService->endShift($activeShift);
        }

        auth()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Turno finalizado e sessão terminada.');
    }

    // Verifica status do turno atual do usuário para controles front-end
    public function checkShiftStatus()
    {
        $user = auth()->user();

        // Se usuário não é médico nem enfermeiro, assume turno ativo (ou trata de outra forma)
        if (!$user->isDoctor() && !$user->isNurse()) {
            return response()->json(['has_active_shift' => true]);
        }

        $activeShift = Shift::where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

        if (!$activeShift) {
            return response()->json([
                'has_active_shift' => false,
                'redirect' => route('shifts.force-start')
            ]);
        }

        // Auto finaliza turno após 12h para evitar excessos
        if ($activeShift->start_time->diffInHours(now()) > 12) {
            $activeShift->update([
                'end_time' => now(),
                'status' => 'completed',
                'notes' => ($activeShift->notes ?? '') . ' [Turno finalizado automaticamente após 12 horas]'
            ]);

            return response()->json([
                'has_active_shift' => false,
                'force_logout' => true,
                'message' => 'Turno finalizado automaticamente após 12 horas.'
            ]);
        }

        return response()->json([
            'has_active_shift' => true,
            'shift_duration' => $activeShift->duration,
            'shift_start' => $activeShift->start_time->format('H:i'),
            'hours_remaining' => 12 - $activeShift->start_time->diffInHours(now())
        ]);
    }
}
