<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Confirmação de Reserva</title>
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #222;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 520px;
            margin: 40px auto;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(124,58,237,0.08), 0 1.5px 6px rgba(255,105,180,0.08);
            padding: 32px 28px;
        }
        .header {
            text-align: center;
            margin-bottom: 24px;
        }
        .header h1 {
            color: #ff69b4;
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
        .info-block {
            background: linear-gradient(90deg, #ffebf7 0%, #f3e8ff 100%);
            border-radius: 12px;
            padding: 18px 20px;
            margin-bottom: 24px;
            text-align: center;
        }
        .info-block strong {
            color: #7c3aed;
            font-size: 1.1rem;
        }
        .details-list {
            list-style: none;
            padding: 0;
            margin: 0 0 24px 0;
        }
        .details-list li {
            margin-bottom: 10px;
            font-size: 1.08rem;
        }
        .codigo-reserva {
            display: inline-block;
            background: linear-gradient(90deg, #ff69b4 0%, #7c3aed 100%);
            color: #fff;
            font-weight: bold;
            padding: 10px 24px;
            border-radius: 32px;
            font-size: 1.15rem;
            letter-spacing: 2px;
            margin: 18px 0;
        }
        .footer {
            text-align: center;
            color: #888;
            font-size: 0.98rem;
            margin-top: 32px;
        }
        .btn {
            display: inline-block;
            background: linear-gradient(90deg, #ff69b4 0%, #7c3aed 100%);
            color: #fff !important;
            padding: 12px 32px;
            border-radius: 32px;
            font-weight: 600;
            text-decoration: none;
            margin-top: 18px;
            box-shadow: 0 2px 8px rgba(255,105,180,0.13);
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>Reserva Confirmada!</h1>
            <p>Olá <strong>{{ $nome }}</strong>, sua reserva foi confirmada com sucesso.</p>
        </div>
        <div class="info-block">
            <ul class="details-list">
                <li><strong>Salão:</strong> {{ $salao }}</li>
                <li><strong>Data:</strong> {{ \Carbon\Carbon::parse($data)->format('d/m/Y') }}</li>
                <li><strong>Horário:</strong> {{ $hora }}</li>
            </ul>
            <div class="codigo-reserva">
                Código da Reserva: {{ $codigo }}
            </div>
        </div>
        <div class="footer">
            Obrigado por usar o <strong>IDCON</strong>!<br>
            <span style="color:#ff69b4;">Transforme seu visual com os melhores salões.</span>
        </div>
    </div>
</body>
</html>