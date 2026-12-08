<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../config/database.php';

function e(mixed $v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function redirect(string $to): never { header('Location: ' . $to); exit; }
function flash(string $key, ?string $value = null): ?string {
    if ($value !== null) { $_SESSION['_flash'][$key] = $value; return null; }
    $v = $_SESSION['_flash'][$key] ?? null; unset($_SESSION['_flash'][$key]); return $v;
}
function csrf_token(): string {
    if (empty($_SESSION['_csrf'])) $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['_csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">'; }
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals(csrf_token(), (string)($_POST['_csrf'] ?? ''))) {
        http_response_code(419); exit('Requête expirée. Rechargez la page.');
    }
}
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): array {
    $u = current_user(); if (!$u) { flash('error', 'Connectez-vous pour continuer.'); redirect('?page=login'); } return $u;
}
function require_role(string ...$roles): array {
    $u = require_login();
    if (!in_array($u['role'], $roles, true)) { http_response_code(403); exit('Accès interdit.'); }
    return $u;
}
function set_user(array $user): void {
    session_regenerate_id(true);
    $_SESSION['user'] = ['id'=>(int)$user['id'], 'name'=>$user['name'], 'email'=>$user['email'], 'role'=>$user['role']];
}
function page_header(string $title): void {
    $u = current_user(); ?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#211b4b"><title><?= e($title) ?> - MonÉvénement</title><link rel="stylesheet" href="css/style.css"></head><body>
<header class="top"><a class="brand" href="?page=home"><span class="brand-mark">M</span><span>MonÉvénement<small>ORGANISEZ · PARTICIPEZ · VIVEZ</small></span></a>
<button class="menu-toggle" type="button" aria-label="Ouvrir le menu" aria-expanded="false" onclick="document.body.classList.toggle('menu-open');this.setAttribute('aria-expanded',document.body.classList.contains('menu-open'))">☰</button>
<nav>
<a href="?page=home">Accueil</a><a href="?page=events">Événements</a>
<?php if ($u): ?><a href="?page=dashboard">Mon espace</a><?php if($u['role']==='participant'): ?><a href="?page=my-registrations">Mes participations</a><?php elseif($u['role']==='admin'): ?><a href="?page=venues">Lieux</a><a href="?page=users">Utilisateurs</a><?php endif; ?><a href="?page=profile">Profil</a>
<form class="inline" method="post" action="?page=logout"><?= csrf_field() ?><button class="nav-logout">Déconnexion</button></form>
<?php else: ?><a href="?page=login">Connexion</a><a class="nav-cta" href="?page=register">Créer un compte</a><?php endif; ?>
</nav></header><main class="container">
<?php if ($m=flash('success')): ?><div class="alert success"><?= e($m) ?></div><?php endif; ?>
<?php if ($m=flash('error')): ?><div class="alert error"><?= e($m) ?></div><?php endif; ?>
<?php
}
function page_footer(): void { ?><footer><div class="footer-inner"><a class="brand" href="?page=home"><span class="brand-mark">M</span><span>MonÉvénement<small>ORGANISEZ · PARTICIPEZ · VIVEZ</small></span></a><p>La plateforme qui simplifie vos événements.</p><span>© <?=date('Y')?> MonÉvénement</span></div></footer><script src="js/app.js"></script></body></html><?php }
function fail(string $message): never { flash('error', $message); redirect($_SERVER['HTTP_REFERER'] ?? '?page=home'); }
