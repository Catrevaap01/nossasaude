@extends('layouts.app')

@section('content')
    <h1>Turno: {{ $shift->id }}</h1>
    <p>Responsável pelo turno: <strong>{{ $shift->user->name }}</strong></p>

    <h2 style="margin-top: 30px;">Todos os pacientes cadastrados neste turno</h2>
    <ul style="list-style-type: none; padding: 0;">
        @forelse ($shift->patients as $patient)
            <li style="margin-bottom: 16px; padding: 15px; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,0.05); background: #fff; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <span style="font-weight: 600; font-size: 1.15em;">{{ $patient->name }}</span>
                    <small style="display: block; margin-top: 4px; color: #555; font-style: italic;">
                        Cadastrado no turno de <span style="color: #007bff; font-weight: 700;">{{ $shift->user->name }}</span>
                    </small>
                </div>
                <div style="text-align: right; font-size: 0.9em; color: #888;">
                    Responsável:
                    <div style="color: #333; font-weight: 600;">{{ $shift->user->name }}</div>
                </div>
            </li>
        @empty
            <li>Nenhum paciente cadastrado neste turno.</li>
        @endforelse
    </ul>

    <h2 style="margin-top: 40px;">Todos os pacientes cadastrados por você em qualquer turno</h2>
    <ul style="list-style-type: none; padding: 0;">
        @forelse ($userPatients as $patient)
            @php
                $firstShift = $patient->shifts->first();
            @endphp
            <li style="margin-bottom: 16px; padding: 15px; border: 1px solid #ccc; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); background: #f9f9f9; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <span style="font-weight: 600; font-size: 1.15em;">{{ $patient->name }}</span>
                    <small style="display: block; margin-top: 4px; color: #666; font-style: italic;">
                        Turno  {{ $firstShift->id ?? 'N/A' }} - {{ $firstShift?->start_time?->format('d/m/Y H:i') ?? 'Data desconhecida' }}
                    </small>
                </div>
                @if($firstShift && $firstShift->user)
                    <div style="text-align: right; font-size: 0.9em; color: #888;">
                        Responsável:
                        <div style="color: #333; font-weight: 600;">{{ $firstShift->user->name }}</div>
                    </div>
                @endif
            </li>
        @empty
            <li>Você não cadastrou nenhum paciente ainda.</li>
        @endforelse
    </ul>
@endsection
