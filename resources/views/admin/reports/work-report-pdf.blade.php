<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relatório de Trabalho</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 30px; }
        .filters { margin-bottom: 20px; background: #f5f5f5; padding: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .summary { background: #e9ecef; padding: 15px; margin-top: 20px; }
        .footer { text-align: center; margin-top: 30px; font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Sistema de Gestão Clínica</h1>
        <h2>Relatório de Horas Trabalhadas</h2>
        <p>Período: {{ $startDate->format('d/m/Y') }} a {{ $endDate->format('d/m/Y') }}</p>
    </div>

    <div class="filters">
        <strong>Filtros Aplicados:</strong>
        @if($filters['role_filter'])
            Função: {{ ucfirst($filters['role_filter']) }} |
        @endif
        @if($filters['department_filter'])
            Departamento: {{ $filters['department_filter'] }} |
        @endif
        Gerado em: {{ now()->format('d/m/Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>ID Profissional</th>
                <th>Função</th>
                <th>Departamento</th>
                <th>Horas Trabalhadas</th>
                <th>Nº Turnos</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $item)
            <tr>
                <td>{{ $item['name'] }}</td>
                <td>{{ $item['professional_id'] }}</td>
                <td>{{ $item['role'] === 'doctor' ? 'Médico' : 'Enfermeiro' }}</td>
                <td>{{ $item['department'] }}</td>
                <td>{{ $item['total_hours'] }}h</td>
                <td>{{ $item['shift_count'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <h3>Resumo</h3>
        @php
            $totalHours = $data->sum('total_hours');
            $totalShifts = $data->sum('shift_count');
            $doctorHours = $data->where('role', 'doctor')->sum('total_hours');
            $nurseHours = $data->where('role', 'nurse')->sum('total_hours');
        @endphp
        <p><strong>Total de Horas Trabalhadas:</strong> {{ $totalHours }}h</p>
        <p><strong>Total de Turnos:</strong> {{ $totalShifts }}</p>
        <p><strong>Horas Médicos:</strong> {{ $doctorHours }}h</p>
        <p><strong>Horas Enfermeiros:</strong> {{ $nurseHours }}h</p>
        <p><strong>Profissionais Ativos:</strong> {{ $data->count() }}</p>
    </div>

    <div class="footer">
        <p>Relatório gerado automaticamente pelo Sistema de Gestão Clínica</p>
        <p>Data de geração: {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>
