@extends('layouts.app')

@section('title', 'QR Code Inválido')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-danger">
                <div class="card-header bg-danger text-white text-center">
                    <h4 class="mb-0">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        QR Code Inválido
                    </h4>
                </div>
                <div class="card-body text-center">
                    <div class="mb-4">
                        <i class="fas fa-qrcode fa-5x text-muted"></i>
                    </div>
                    
                    <h5 class="text-danger mb-3">Código QR Não Reconhecido</h5>
                    
                    <p class="text-muted mb-4">
                        O código QR que tentou aceder é inválido, expirou ou não existe no sistema. 
                        Verifique se está a utilizar o código correto ou contacte a administração.
                    </p>
                    
                    <div class="d-grid gap-2">
                        <a href="{{ route('patients.index') }}" class="btn btn-primary">
                            <i class="fas fa-users me-2"></i>
                            Ver Lista de Pacientes
                        </a>
                        
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-home me-2"></i>
                            Voltar ao Dashboard
                        </a>
                    </div>
                </div>
                
                <div class="card-footer text-center">
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        Em caso de emergência, contacte imediatamente a equipa médica
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
