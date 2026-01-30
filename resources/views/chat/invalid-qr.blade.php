<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>QR Code Inválido</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .error-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            padding: 40px;
            text-align: center;
            max-width: 500px;
        }
        
        .error-icon {
            font-size: 4rem;
            color: #dc3545;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-icon">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        
        <h2 class="text-danger mb-3">QR Code Inválido</h2>
        
        <p class="text-muted mb-4">
            O código QR que tentou aceder é inválido ou expirou. 
            Por favor, verifique se está a utilizar o código correto ou 
            contacte a equipa médica para obter um novo código.
        </p>
        
        <div class="d-grid gap-2">
            <button class="btn btn-primary" onclick="history.back()">
                <i class="fas fa-arrow-left me-2"></i>
                Voltar
            </button>
            
            <a href="tel:+351234567890" class="btn btn-outline-danger">
                <i class="fas fa-phone me-2"></i>
                Contactar Hospital
            </a>
        </div>
        
        <hr class="my-4">
        
        <small class="text-muted">
            <i class="fas fa-info-circle me-1"></i>
            Em caso de emergência, ligue 112
        </small>
    </div>
</body>
</html>
