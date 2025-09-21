<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bem-vindo(a) - {{$company->name}}</title>
    <style>
        body {
            margin: 0;
            padding: 20px;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background-color: #f5f5f5;
            line-height: 1.6;
        }

        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .header {
            background-color: #2563eb;
            color: white;
            text-align: center;
            padding: 30px 20px;
            border-radius: 12px 12px 0 0;
        }

        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
        }

        .content {
            padding: 30px;
            background-color: #f8f9fa;
            color: #374151;
        }

        .greeting {
            font-size: 18px;
            font-weight: 500;
            margin-bottom: 20px;
            color: #1f2937;
        }

        .welcome-text {
            font-size: 16px;
            margin-bottom: 15px;
            color: #4b5563;
        }

        .message {
            font-size: 16px;
            margin-bottom: 25px;
            color: #4b5563;
        }

        .cta {
            font-size: 16px;
            font-weight: 500;
            color: #1f2937;
        }

        .footer {
            background-color: #e5e7eb;
            text-align: center;
            padding: 20px;
            font-size: 14px;
            color: #6b7280;
        }

        .emoji {
            font-size: 18px;
        }
    </style>
</head>
<body>
<div class="email-container">
    <div class="header">
        <h1>Bem-vindo(a)!</h1>
    </div>

    <div class="content">
        <div class="greeting">
            Olá, {{$employee->nome}} <span class="emoji">👋</span>
        </div>

        <div class="welcome-text">
            Seja muito bem-vindo(a) à <strong>{{$company->razao_social}}</strong>!
        </div>

        <div class="message">
            Estamos muito felizes em ter você no time e esperamos que essa nova jornada seja incrível.
        </div>

        <div class="cta">
            Conte conosco para o que precisar. <span class="emoji">🚀</span>
        </div>
    </div>

    <div class="footer">
        © 2025 {{$company->razao_social}} - Todos os direitos reservados.
    </div>
</div>
</body>
</html>
