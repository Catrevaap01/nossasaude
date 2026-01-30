<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pulseira - {{ $patient->name }}</title>
    <style>
        @media print {
            body { margin: 0; }
            .no-print { display: none; }
        }
        
        .wristband {
            width: 250mm;
            height: 25mm;
            border: 2px solid #000;
            display: flex;
            align-items: center;
            padding: 5mm;
            font-family: Arial, sans-serif;
            page-break-after: always;
        }
        
        .patient-info {
            flex: 1;
            margin-right: 10mm;
        }
        
        .patient-name {
            font-size: 14pt;
            font-weight: bold;
            margin-bottom: 2mm;
        }
        
        .patient-details {
            font-size: 10pt;
            line-height: 1.2;
        }
        
        .qr-code {
            text-align: center;
        }
        
        .qr-code img {
            width: 15mm;
            height: 15mm;
        }
        
        .qr-code-text {
            font-size: 8pt;
            margin-top: 1mm;
        }
        
        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }
    </style>
</head>
<body>
    <button onclick="window.print()" class="print-button no-print" 
            style="padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">
        <i class="fas fa-print"></i> Imprimir Pulseira
    </button>

    <div class="wristband">
        <div class="patient-info">
            <div class="patient-name">{{ $patient->name }}</div>
            <div class="patient-details">
                <div><strong>Doc:</strong> {{ $patient->document_number }}</div>
                <div><strong>Nasc:</strong> {{ $patient->birth_date->format('d/m/Y') }}</div>
                <div><strong>Admissão:</strong> {{ $patient->admission_date->format('d/m/Y H:i') }}</div>
            </div>
        </div>
        <div class="qr-code">
            <img src="{{ asset($qrCode->file_path) }}" alt="QR Code">
            <div class="qr-code-text">{{ $qrCode->code }}</div>
        </div>
    </div>

    <script>
        // Auto print when page loads
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        }
    </script>
</body>
</html>
