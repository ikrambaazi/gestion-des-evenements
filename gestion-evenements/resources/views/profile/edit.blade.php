<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mon profil</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
<div class="auth-container">
    <div class="auth-header">
        <h1>Mon profil</h1>
        <p>Modifier mes informations personnelles</p>
    </div>

    @if (session('success')) <p class="success-message">{{ session('success') }}</p> @endif
    @if ($errors->any())
        @foreach ($errors->all() as $error) <p class="error-message">{{ $error }}</p> @endforeach
    @endif

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Nom complet</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
        </div>
        <div class="form-group">
            <label>Nouveau mot de passe (facultatif)</label>
            <input type="password" name="password" placeholder="Laisser vide pour conserver l'ancien">
        </div>
        <div class="form-group">
            <label>Confirmer le nouveau mot de passe</label>
            <input type="password" name="password_confirmation">
        </div>
        <button class="auth-button" type="submit">Enregistrer</button>
    </form>

    <p style="text-align:center;margin-top:20px"><a href="{{ route('dashboard') }}">Retour au tableau de bord</a></p>
</div>
</body>
</html>
