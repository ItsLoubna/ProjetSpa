<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification e-mail</title>
</head>
<body style="font-family: Arial, sans-serif; max-width: 560px; margin: 80px auto; padding: 24px; border: 1px solid #ddd; border-radius: 12px; background: #fff;">
    <h1>Vérifiez votre adresse e-mail</h1>

    <p>Merci pour votre inscription ! Avant de continuer, veuillez vérifier votre adresse e-mail en cliquant sur le lien envoyé à <strong>{{ auth()->user()->email }}</strong>.</p>

    @if (session('status'))
        <div style="background: #e8f5e9; color: #1b5e20; padding: 12px; border-radius: 8px; margin: 16px 0;">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" style="padding: 12px 18px; cursor: pointer; border: none; background: #111827; color: white; border-radius: 8px;">
            Renvoyer le lien de vérification
        </button>
    </form>

    <p style="margin-top: 20px;">
        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Se déconnecter</a>
    </p>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</body>
</html>
