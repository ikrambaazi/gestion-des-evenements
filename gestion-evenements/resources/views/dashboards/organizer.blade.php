<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Espace organisateur</title><link rel="stylesheet" href="{{ asset('css/auth.css') }}"></head>
<body><div class="auth-container"><div class="auth-header"><h1>Espace organisateur</h1><p>Bienvenue {{ auth()->user()->name }}</p></div>
@if(session('success'))<p class="success-message">{{ session('success') }}</p>@endif
<p>Votre rôle : Organisateur</p><p><a href="{{ route('profile.edit') }}">Modifier mon profil</a></p>
<form method="POST" action="{{ route('logout') }}">@csrf<button class="auth-button">Déconnexion</button></form></div></body></html>
