<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h2 style="color: #1E40AF;">Importação de Usuários Concluída</h2>

        <p>A importação do arquivo CSV foi finalizada. Confira o resumo:</p>

        <table style="width: 100%; border-collapse: collapse; margin: 20px 0;">
            <tr>
                <td style="padding: 8px; border: 1px solid #ddd; background-color: #f0fdf4; font-weight: bold;">Importados com sucesso</td>
                <td style="padding: 8px; border: 1px solid #ddd; background-color: #f0fdf4; text-align: center;">{{ $imported }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border: 1px solid #ddd; background-color: #fef2f2; font-weight: bold;">Erros</td>
                <td style="padding: 8px; border: 1px solid #ddd; background-color: #fef2f2; text-align: center;">{{ count($errors) }}</td>
            </tr>
        </table>

        @if(count($errors) > 0)
        <h3 style="color: #DC2626;">Detalhes dos erros:</h3>
        <ul style="background-color: #fef2f2; padding: 15px 30px; border-radius: 4px;">
            @foreach($errors as $error)
                <li style="margin-bottom: 4px;">{{ $error }}</li>
            @endforeach
        </ul>
        @endif

        <p style="color: #6B7280; font-size: 14px; margin-top: 30px;">
            — Sistema Fontecred
        </p>
    </div>
</body>
</html>
