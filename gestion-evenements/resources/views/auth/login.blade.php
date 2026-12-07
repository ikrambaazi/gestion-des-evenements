
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - EventManager</title>

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>

<body>

<div class="auth-container">

    <div class="auth-header">
        <h1>EventManager</h1>
        <p>Bienvenue ! Connectez-vous à votre compte.</p>
    </div>

    <form action="{{ route('login.post') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email"
                   value="{{ old('email') }}"
                   placeholder="Votre adresse email" required>
        </div>

        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="password"
                   placeholder="Votre mot de passe" required>
        </div>

        @if ($errors->any())
            <p class="error-message">
                {{ $errors->first() }}
            </p>
        @endif

        <button type="submit" class="auth-button">
            Se connecter
        </button>
    </form>

    <div class="auth-footer">
        Vous n'avez pas de compte ?
        <a href="{{ route('register') }}">S'inscrire</a>
    </div>

</div>

</body>
</html>
