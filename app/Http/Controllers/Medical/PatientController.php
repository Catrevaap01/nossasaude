<?php

namespace App\Http\Controllers\Medical;

use App\Http\Controllers\Controller;
use App\Http\Requests\PatientRequest;
use App\Models\Patient;
use App\Services\QRCodeService;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    protected $qrCodeService;

    public function __construct(QRCodeService $qrCodeService)
    {
        $this->qrCodeService = $qrCodeService;
    }

    /**
     * Mostra a lista de pacientes
     */
    public function index()
    {
        $patients = Patient::with('qrCode')
            ->where('status', 'active')
            ->paginate(15);

        return view('medical.patients.index', compact('patients'));
    }

    /**
     * Mostra o formulário de criação de paciente
     */
    public function create()
    {
        return view('medical.patients.create', [
            'departments' => $this->getMedicalDepartments(),
            'genders' => $this->getGenderOptions(),
            'bloodTypes' => $this->getBloodTypeOptions()
        ]);
    }

    /**
     * Mostra o formulário de edição de paciente
     */
    public function edit(Patient $patient)
    {
        return view('medical.patients.edit', [
            'patient' => $patient,
            'departments' => $this->getMedicalDepartments(),
            'genders' => $this->getGenderOptions(),
            'bloodTypes' => $this->getBloodTypeOptions()
        ]);
    }

    /**
     * Atualiza os dados de um paciente existente
     */
    public function update(PatientRequest $request, Patient $patient)
    {
        $patient->update($request->validated());

        return redirect()->route('patients.show', $patient)
            ->with('success', 'Dados do paciente atualizados!');
    }

    /**
     * Mostra os detalhes de um paciente específico
     */
    public function show(Patient $patient)
    {
        $patient->load(['qrCode', 'medicalRecords.creator', 'shifts.user']);
        
        return view('medical.patients.show', compact('patient'));
    }

    /**
     * Armazena um novo paciente no banco de dados
     */
    public function store(PatientRequest $request)
    {
        $patient = Patient::create($request->validated());
        
        // Generate QR Code for the patient
        $this->qrCodeService->generateForPatient($patient);

        return redirect()->route('patients.show', $patient)
            ->with('success', 'Paciente registado com sucesso!');
    }

    /**
     * Acesso ao paciente via QR Code (API)
     */
    public function accessByQR(Request $request, string $code)
    {
        $patient = $this->qrCodeService->validateCode($code);

        if (!$patient) {
            return response()->json(['error' => 'Código QR inválido ou expirado'], 404);
        }

        // If it's a medical staff member accessing via QR
        if (auth()->check() && (auth()->user()->isDoctor() || auth()->user()->isNurse())) {
            return redirect()->route('patients.qr-access', ['code' => $code]);
        }

        return response()->json([
            'patient' => $patient->load(['qrCode', 'medicalRecords' => function($query) {
                $query->latest()->limit(10);
            }])
        ]);
    }

    /**
     * Acesso médico via QR Code (interface)
     */
    public function qrAccess(string $code)
    {
        $patient = $this->qrCodeService->validateCode($code);

        if (!$patient) {
            return view('medical.patients.qr-invalid');
        }

        // Load complete patient data for medical staff
        $patient->load([
            'qrCode',
            'medicalRecords' => function($query) {
                $query->with('creator')->latest();
            },
            'shifts' => function($query) {
                $query->with('user')->latest()->limit(10);
            },
            'notifications' => function($query) {
                $query->latest()->limit(10);
            }
        ]);

        // Log the access for audit
        \App\Models\AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'qr_access',
            'model_type' => 'Patient',
            'model_id' => $patient->id,
            'new_values' => [
                'accessed_via' => 'qr_code',
                'qr_code' => $code,
                'access_time' => now(),
                'user_agent' => request()->userAgent(),
            ],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return view('medical.patients.qr-access', compact('patient', 'code'));
    }

    /**
     * Gera a pulseira do paciente com QR Code
     */
    public function generateWristband(Patient $patient)
    {
        $qrCode = $patient->qrCode;
        
        if (!$qrCode) {
            $qrCode = $this->qrCodeService->generateForPatient($patient);
        }

        return view('medical.patients.wristband', compact('patient', 'qrCode'));
    }

    /**
     * Ações rápidas para o paciente
     */
    public function quickActions(Request $request, Patient $patient)
    {
        $action = $request->input('action');
        
        switch ($action) {
            case 'add_to_shift':
                $activeShift = \App\Models\Shift::where('user_id', auth()->id())
                    ->where('status', 'active')
                    ->first();
                
                if ($activeShift) {
                    $activeShift->patients()->syncWithoutDetaching([$patient->id]);
                    return response()->json(['success' => true, 'message' => 'Paciente adicionado ao turno']);
                }
                return response()->json(['success' => false, 'message' => 'Nenhum turno ativo encontrado']);
                
            case 'start_chat':
                $chatService = app(\App\Services\ChatService::class);
                $chatRoom = $chatService->createChatRoom($patient, 'Consulta via QR - ' . auth()->user()->name);
                $chatRoom = $chatService->assignStaffToChatRoom($chatRoom, auth()->user());
                
                return response()->json([
                    'success' => true, 
                    'redirect' => route('chat.staff', $chatRoom)
                ]);
                
            case 'emergency_alert':
                $notificationService = app(\App\Services\NotificationService::class);
                $notificationService->createCriticalAlert(
                    $patient,
                    'ALERTA: Situação de emergência reportada via QR por ' . auth()->user()->name
                );
                
                return response()->json(['success' => true, 'message' => 'Alerta de emergência enviado']);
                
            default:
                return response()->json(['success' => false, 'message' => 'Ação não reconhecida']);
        }
    }

    /**
     * Lista de departamentos médicos
     */
    protected function getMedicalDepartments(): array
    {
        return [
            'emergencia' => 'Emergência',
            'cardiologia' => 'Cardiologia',
            'neurologia' => 'Neurologia',
            'pediatria' => 'Pediatria',
            'ortopedia' => 'Ortopedia',
            'ginecologia' => 'Ginecologia',
            'cirurgia' => 'Cirurgia',
            'medicina_interna' => 'Medicina Interna',
            'uti' => 'UTI',
            'diagnostico' => 'Diagnóstico'
        ];
    }

    /**
     * Opções de gênero
     */
    protected function getGenderOptions(): array
    {
        return [
            'male' => 'Masculino',
            'female' => 'Feminino',
            'other' => 'Outro'
        ];
    }

    /**
     * Tipos sanguíneos
     */
    protected function getBloodTypeOptions(): array
    {
        return [
            'A+' => 'A+',
            'A-' => 'A-',
            'B+' => 'B+',
            'B-' => 'B-',
            'AB+' => 'AB+',
            'AB-' => 'AB-',
            'O+' => 'O+',
            'O-' => 'O-'
        ];
    }
    public function destroy(Patient $patient)
{
    $patient->delete();

    return redirect()->route('patients.index')->with('success', 'Paciente removido com sucesso!');
}

}
