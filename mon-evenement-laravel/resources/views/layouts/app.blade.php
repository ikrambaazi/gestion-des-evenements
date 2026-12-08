<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'MonEvenement') · MonEvenement</title>
  <meta name="description" content="MonEvenement, plateforme de gestion des événements universitaires et professionnels.">
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <script defer src="{{ asset('js/app.js') }}"></script>
</head>
<body>
<div class="app-shell">
  <aside class="sidebar" id="sidebar">
    <a class="brand" href="{{ route('home') }}"><span class="brand-mark">M</span><span>Mon<span class="brand-light">Evenement</span><small>EVENT MANAGEMENT</small></span></a>
    <div class="side-label">ESPACE DE TRAVAIL</div>
    <nav class="side-nav">
      <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}"><span>◫</span> Vue d'ensemble</a>
      <a class="{{ request()->routeIs('events.*') ? 'active' : '' }}" href="{{ route('events.index') }}"><span>▦</span> Événements</a>
      <a href="{{ route('events.create') }}"><span>＋</span> Créer un événement</a>
    </nav>
    <div class="sidebar-bottom"><div class="help-card"><span class="help-icon">✦</span><strong>Un événement en tête ?</strong><p>Donnez vie à votre prochaine rencontre.</p><a href="{{ route('events.create') }}">Commencer <span>↗</span></a></div><div class="profile-mini"><div class="avatar">ME</div><div><strong>MonEvenement</strong><small>Workspace ENSAJ</small></div><span class="dots">•••</span></div></div>
  </aside>
  <main class="main-area">
    <header class="topbar"><button class="menu-toggle" id="menuToggle" aria-label="Ouvrir le menu">☰</button><div class="breadcrumb">Workspace <span>/</span> <strong>@yield('breadcrumb','Vue d’ensemble')</strong></div><div class="top-actions"><span class="date-chip">{{ now()->translatedFormat('l d F Y') }}</span><div class="top-avatar">ME</div></div></header>
    <div class="page-content">@if(session('success'))<div class="alert-success">{{ session('success') }}</div>@endif @yield('content')</div>
    <footer class="footer"><span>© {{ date('Y') }} MonEvenement</span><span>Conçu pour les campus & les organisations <b>✦</b></span></footer>
  </main>
</div>
</body></html>