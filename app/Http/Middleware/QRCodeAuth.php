<?php

namespace App\Http\Middleware;

use App\Services\QRCodeService;
use Closure;
use Illuminate\Http\Request;

class QRCodeAuth
{
    protected $qrCodeService;

    public function __construct(QRCodeService $qrCodeService)
    {
        $this->qrCodeService = $qrCodeService;
    }

    public function handle(Request $request, Closure $next)
    {
        $code = $request->route('code') ?? $request->input('qr_code');

        if (!$code) {
            return response()->json(['error' => 'Código QR não fornecido'], 400);
        }

        $patient = $this->qrCodeService->validateCode($code);

        if (!$patient) {
            return response()->json(['error' => 'Código QR inválido ou expirado'], 404);
        }

        // Add patient to request for use in controller
        $request->merge(['validated_patient' => $patient]);

        return $next($request);
    }
}
