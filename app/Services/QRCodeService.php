<?php

namespace App\Services;

use App\Models\Patient;
use App\Models\QRCode;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode as QrCodeGenerator;

class QRCodeService
{
    /**
     * Gera e salva um QR Code para o paciente
     */
    public function generateForPatient(Patient $patient): QRCode
    {
        $code = $this->generateUniqueCode();
        $filePath = $this->generateQRCodeImage($code, $patient);

        return QRCode::create([
            'patient_id' => $patient->id,
            'code' => $code,
            'file_path' => $filePath,
            'generated_at' => now(),
            'is_active' => true,
        ]);
    }

    /**
     * Gera um código único no padrão PAT-XXXXXXXXXX
     */
    private function generateUniqueCode(): string
    {
        do {
            $code = 'PAT-' . Str::upper(Str::random(10));
        } while (QRCode::where('code', $code)->exists());

        return $code;
    }

    /**
     * Gera o arquivo SVG do QR Code (sem uso de imagick)
     */
    private function generateQRCodeImage(string $code, Patient $patient): string
    {
        $fileName = "qr_code_{$patient->id}_{$code}.svg"; // SVG em vez de PNG
        $filePath = "qr-codes/{$fileName}";
        $fullPath = public_path($filePath);

        if (!file_exists(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0755, true);
        }

        $url = route('patients.qr-access', ['code' => $code]);

        QrCodeGenerator::format('svg')
            ->size(300)
            ->generate($url, $fullPath);

        return $filePath;
    }

    /**
     * Valida o código do QR e retorna o paciente, se válido e não expirado
     */
    public function validateCode(string $code): ?Patient
    {
        $qrCode = QRCode::where('code', $code)
            ->where('is_active', true)
            ->first();

        if (!$qrCode || $qrCode->isExpired()) {
            return null;
        }

        return $qrCode->patient;
    }

    /**
     * Retorna a URL de acesso para o QR Code
     */
    public function getAccessUrl(string $code): string
    {
        return route('patients.qr-access', ['code' => $code]);
    }

    /**
     * Regenera um QR Code para o paciente, desativando os anteriores
     */
    public function regenerateForPatient(Patient $patient): QRCode
    {
        QRCode::where('patient_id', $patient->id)->update(['is_active' => false]);
        return $this->generateForPatient($patient);
    }
}
