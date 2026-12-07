<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Administration</title><link rel="stylesheet" href="{{ asset('css/auth.css') }}"></head>
<body><div class="auth-container">
<div class="auth-header"><h1>Administration</h1><p>Gestion des utilisateurs et des rôles</p></div>
@if(session('success'))<p class="success-message">{{ session('success') }}</p>@endif
@if($errors->any())@foreach($errors->all() as $error)<p class="error-message">{{ $error }}</p>@endforeach@endif
<p>Connecté : <strong>{{ auth()->user()->name }}</strong> — Administrateur</p>
<p><a href="{{ route('profile.edit') }}">Modifier mon profil</a></p>
<h2>Utilisateurs</h2>
@foreach($users as $user)
<form method="POST" action="{{ route('admin.users.role', $user) }}" style="border-top:1px solid #ddd;padding:12px 0">
@csrf @method('PATCH')
<strong>{{ $user->name }}</strong><br>{{ $user->email }}
<select name="role">@foreach(['participant','organizer','admin'] as $role)<option value="{{ $role }}" @selected($user->role === $role)>{{ ucfirst($role) }}</option>@endforeach</select>
<button type="submit">Enregistrer le rôle</button>
</form>
@endforeach
<form method="POST" action="{{ route('logout') }}">@csrf<button class="auth-button">Déconnexion</button></form>
</div></body></html>
