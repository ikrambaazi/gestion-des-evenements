
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - EventManager</title>

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>

<body>

<div class="auth-container">

    <div class="auth-header">
        <h1>Créer un compte</h1>
        <p>Rejoignez notre plateforme événementielle.</p>
    </div>

    <form action="{{ route('register.post') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nom complet</label>
            <input type="text" name="name"
                   value="{{ old('name') }}"
                   placeholder="Votre nom" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email"
                   value="{{ old('email') }}"
                   placeholder="Votre email" required>
        </div>

        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="password"
                   placeholder="Minimum 8 caractères" required>
        </div>

        <div class="form-group">
            <label>Confirmer le mot de passe</label>
            <input type="password"
                   name="password_confirmation"
                   placeholder="Confirmer le mot de passe" required>
        </div>

        @if ($errors->any())
            @foreach ($errors->all() as $error)
                <p class="error-message">{{ $error }}</p>
            @endforeach
        @endif

        <button type="submit" class="auth-button">
            Créer mon compte
        </button>
    </form>

    <div class="auth-footer">
        Vous avez déjà un compte ?
        <a href="{{ route('login') }}">Se connecter</a>
    </div>

</div>

</body>
</html>
