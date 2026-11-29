<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Recuperação de Senha — FansRangers</title>
</head>
<body style="margin:0;padding:24px;background-color:#0f221a;color:#ebe3d5;font-family:Arial,Helvetica,sans-serif;">
    <div style="max-width:560px;margin:0 auto;background-color:#132a20;border:1px solid #304d3f;border-radius:12px;padding:32px;">
        <p style="margin:0 0 8px 0;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#e9c176;font-weight:bold;">
            FansRangers • Ordem dos Arqueiros
        </p>
        <h1 style="margin:0 0 16px 0;font-size:24px;color:#f4efe4;">
            Recuperação da Palavra de Passe
        </h1>
        <p style="margin:0 0 16px 0;font-size:14px;line-height:1.6;color:#c2c8c2;">
            Saudações, <strong style="color:#f4efe4;">{{ $user->name }}</strong>. Recebemos uma solicitação para redefinir sua senha de acesso ao fórum dos 50 Feudos.
        </p>
        <p style="margin:24px 0;">
            <a href="{{ $resetUrl }}" style="display:inline-block;padding:12px 24px;background-color:#e9c176;color:#1b120c;text-decoration:none;border-radius:8px;font-weight:bold;font-size:14px;">
                Redefinir Minha Senha
            </a>
        </p>
        <p style="margin:0 0 12px 0;font-size:12px;line-height:1.5;color:#8c928d;">
            Este link expira em <strong>60 minutos</strong>. Se você não solicitou a recuperação, pode ignorar este e-mail com segurança.
        </p>
        <hr style="border:none;border-top:1px solid #2d4a3e;margin:20px 0;">
        <p style="margin:0;font-size:11px;color:#8c928d;">
            Enviado por {{ config('mail.from.address', 'comercial@coutotech.com.br') }} • Portal FansRangers
        </p>
    </div>
</body>
</html>
