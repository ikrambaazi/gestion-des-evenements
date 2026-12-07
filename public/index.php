<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/includes/bootstrap.php';
verify_csrf();
$page = $_GET['page'] ?? 'home';
$method = $_SERVER['REQUEST_METHOD'];

try {
switch ($page) {
case 'home':
    page_header('Accueil');
    echo '<section class="hero"><h1>Organisez et participez à vos événements</h1><p>Une plateforme simple pour gérer les événements, les lieux et les inscriptions.</p><a class="btn" href="?page=events">Découvrir les événements</a></section>';
    page_footer(); break;

case 'register':
    if ($method === 'POST') {
        $name=trim($_POST['name']??''); $email=strtolower(trim($_POST['email']??'')); $pass=$_POST['password']??'';
        if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($pass)<8 || $pass!==($_POST['password_confirmation']??'')) fail('Vérifiez les champs et le mot de passe (8 caractères minimum).');
        $count=(int)db()->query('SELECT COUNT(*) FROM users')->fetchColumn();
        $role=$count===0?'admin':'participant';
        $q=db()->prepare('INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)');
        try{$q->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT),$role]);}catch(PDOException $ex){if($ex->getCode()==='23000') fail('Cette adresse email est déjà utilisée.'); throw $ex;}
        set_user(['id'=>db()->lastInsertId(),'name'=>$name,'email'=>$email,'role'=>$role]); flash('success','Compte créé avec succès.'); redirect('?page=dashboard');
    }
    page_header('Inscription'); ?>
    <section class="auth"><h1>Créer un compte</h1><form method="post"><?= csrf_field() ?>
    <label>Nom complet<input name="name" required maxlength="120"></label><label>Email<input type="email" name="email" required></label>
    <label>Mot de passe<input type="password" name="password" minlength="8" required></label><label>Confirmer le mot de passe<input type="password" name="password_confirmation" required></label>
    <button class="btn">Créer mon compte</button></form><p>Déjà inscrit ? <a href="?page=login">Se connecter</a></p></section><?php page_footer(); break;

case 'login':
    if ($method==='POST') {
        $q=db()->prepare('SELECT * FROM users WHERE email=?'); $q->execute([strtolower(trim($_POST['email']??''))]); $user=$q->fetch();
        if (!$user || !password_verify($_POST['password']??'', $user['password'])) fail('Email ou mot de passe incorrect.');
        set_user($user); flash('success','Connexion réussie.'); redirect('?page=dashboard');
    }
    page_header('Connexion'); ?>
    <section class="auth"><h1>Connexion</h1><form method="post"><?= csrf_field() ?><label>Email<input type="email" name="email" required></label><label>Mot de passe<input type="password" name="password" required></label><button class="btn">Se connecter</button></form><p>Pas de compte ? <a href="?page=register">S'inscrire</a></p></section><?php page_footer(); break;

case 'logout':
    require_login(); if($method!=='POST') redirect('?page=dashboard'); $_SESSION=[]; session_regenerate_id(true); flash('success','Déconnexion réussie.'); redirect('?page=login'); break;

case 'dashboard':
    $u=require_login(); page_header('Tableau de bord'); echo '<h1>Bienvenue '.e($u['name']).'</h1><p>Rôle : <strong>'.e($u['role']).'</strong></p>';
    if($u['role']==='admin') {
        $users=db()->query('SELECT id,name,email,role FROM users ORDER BY name')->fetchAll();
        echo '<h2>Gestion des utilisateurs</h2><div class="table-wrap"><table><tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Action</th></tr>';
        foreach($users as $x){echo '<tr><td>'.e($x['name']).'</td><td>'.e($x['email']).'</td><td><form method="post" action="?page=role">'.csrf_field().'<input type="hidden" name="id" value="'.(int)$x['id'].'"><select name="role">';foreach(['participant','organizer','admin'] as $r) echo '<option '.($r===$x['role']?'selected':'').' value="'.$r.'">'.$r.'</option>';echo '</select></td><td><button class="btn small">Modifier</button></form></td></tr>';}
        echo '</table></div>';
        echo '<h2>Ajouter un lieu</h2><form class="panel" method="post" action="?page=venue-add">'.csrf_field().'<label>Nom<input name="name" required></label><label>Adresse<input name="address" required></label><label>Capacité<input type="number" min="1" name="capacity" required></label><label>Description<textarea name="description"></textarea></label><button class="btn">Ajouter le lieu</button></form>';
    }
    if(in_array($u['role'],['admin','organizer'],true)){
        echo '<h2>Créer un événement</h2><form class="panel" method="post" action="?page=event-add">'.csrf_field().'<label>Titre<input name="title" required></label><label>Description<textarea name="description" required></textarea></label><label>Date<input type="date" name="event_date" required></label><label>Début<input type="time" name="start_time" required></label><label>Fin<input type="time" name="end_time" required></label><label>Capacité<input type="number" min="1" name="max_capacity" required></label><label>Lieu<select name="venue_id" required>';
        foreach(db()->query('SELECT id,name FROM venues ORDER BY name') as $v) echo '<option value="'.(int)$v['id'].'">'.e($v['name']).'</option>';
        echo '</select></label><button class="btn">Créer l’événement</button></form>';
    }
    if($u['role']==='organizer') {
        $q=db()->prepare('SELECT e.*,v.name venue FROM events e JOIN venues v ON v.id=e.venue_id WHERE e.organizer_id=? ORDER BY e.event_date');$q->execute([$u['id']]);$mine=$q->fetchAll();
        echo '<h2>Mes événements</h2>'; foreach($mine as $ev) echo '<article class="event"><h3>'.e($ev['title']).'</h3><p>'.e($ev['event_date']).' — '.e($ev['venue']).'</p><a href="?page=attendees&id='.(int)$ev['id'].'">Voir les inscrits</a></article>';
    }
    echo '<p><a href="?page=events">Consulter tous les événements</a> · <a href="?page=profile">Modifier mon profil</a></p>'; page_footer(); break;

case 'role':
    $u=require_role('admin'); if($method!=='POST') redirect('?page=dashboard');
    $id=(int)($_POST['id']??0);$role=$_POST['role']??'';
    if(!in_array($role,['admin','organizer','participant'],true)) fail('Rôle invalide.');
    if($id===$u['id'] && $role!=='admin') fail('Vous ne pouvez pas retirer votre propre rôle administrateur.');
    $q=db()->prepare('UPDATE users SET role=? WHERE id=?');$q->execute([$role,$id]);flash('success','Rôle mis à jour.');redirect('?page=dashboard');

case 'profile':
    $u=require_login();
    if($method==='POST'){
        $name=trim($_POST['name']??'');$email=strtolower(trim($_POST['email']??''));$pass=$_POST['password']??'';
        if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)) fail('Nom ou email invalide.');
        $q=db()->prepare('SELECT id FROM users WHERE email=? AND id<>?');$q->execute([$email,$u['id']]);if($q->fetch()) fail('Email déjà utilisé.');
        if($pass!=='' && strlen($pass)<8) fail('Le nouveau mot de passe doit contenir au moins 8 caractères.');
        if($pass!==''){$q=db()->prepare('UPDATE users SET name=?,email=?,password=? WHERE id=?');$q->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT),$u['id']]);}
        else{$q=db()->prepare('UPDATE users SET name=?,email=? WHERE id=?');$q->execute([$name,$email,$u['id']]);}
        $_SESSION['user']['name']=$name;$_SESSION['user']['email']=$email;flash('success','Profil mis à jour.');redirect('?page=profile');
    }
    page_header('Mon profil'); ?><section class="auth"><h1>Mon profil</h1><form method="post"><?=csrf_field()?><label>Nom<input name="name" value="<?=e($u['name'])?>" required></label><label>Email<input type="email" name="email" value="<?=e($u['email'])?>" required></label><label>Nouveau mot de passe (facultatif)<input type="password" name="password" minlength="8"></label><button class="btn">Enregistrer</button></form></section><?php page_footer(); break;

case 'events':
    $rows=db()->query("SELECT e.*,v.name venue,u.name organizer,(SELECT COUNT(*) FROM registrations r WHERE r.event_id=e.id AND r.status<>'cancelled') registered FROM events e JOIN venues v ON v.id=e.venue_id JOIN users u ON u.id=e.organizer_id ORDER BY e.event_date,e.start_time")->fetchAll();
    page_header('Événements');echo '<h1>Événements</h1><div class="grid">';
    foreach($rows as $ev){echo '<article class="event"><h2>'.e($ev['title']).'</h2><p>'.nl2br(e($ev['description'])).'</p><p>📅 '.e($ev['event_date']).' · '.e(substr($ev['start_time'],0,5)).'–'.e(substr($ev['end_time'],0,5)).'</p><p>📍 '.e($ev['venue']).' · Organisé par '.e($ev['organizer']).'</p><p>'.(int)$ev['registered'].' / '.(int)$ev['max_capacity'].' places</p>';
    if($u=current_user()){if($u['role']==='participant')echo '<form method="post" action="?page=register-event">'.csrf_field().'<input type="hidden" name="event_id" value="'.(int)$ev['id'].'"><button class="btn">S’inscrire</button></form>';}else echo '<a class="btn" href="?page=login">Connectez-vous pour vous inscrire</a>';
    echo '</article>';}echo '</div>';page_footer();break;

case 'register-event':
    $u=require_role('participant');if($method!=='POST')redirect('?page=events');$id=(int)($_POST['event_id']??0);
    $q=db()->prepare('SELECT e.max_capacity,(SELECT COUNT(*) FROM registrations r WHERE r.event_id=e.id AND r.status<>\'cancelled\') n FROM events e WHERE e.id=?');$q->execute([$id]);$ev=$q->fetch();if(!$ev)fail('Événement introuvable.');if($ev['n'] >= $ev['max_capacity'])fail('Événement complet.');
    $q=db()->prepare("INSERT INTO registrations(user_id,event_id,status) VALUES(?,?,'confirmed') ON DUPLICATE KEY UPDATE status='confirmed',registered_at=CURRENT_TIMESTAMP");$q->execute([$u['id'],$id]);flash('success','Inscription enregistrée.');redirect('?page=events');

case 'attendees':
    $u=require_role('admin','organizer');$id=(int)($_GET['id']??0);$sql='SELECT r.status,r.registered_at,u.name,u.email FROM registrations r JOIN users u ON u.id=r.user_id JOIN events e ON e.id=r.event_id WHERE e.id=?';$args=[$id];if($u['role']==='organizer'){$sql.=' AND e.organizer_id=?';$args[]=$u['id'];}$q=db()->prepare($sql);$q->execute($args);page_header('Participants');echo '<h1>Inscriptions</h1><table><tr><th>Nom</th><th>Email</th><th>Statut</th><th>Date</th></tr>';foreach($q as $r)echo '<tr><td>'.e($r['name']).'</td><td>'.e($r['email']).'</td><td>'.e($r['status']).'</td><td>'.e($r['registered_at']).'</td></tr>';echo '</table>';page_footer();break;

case 'venue-add':
    require_role('admin');if($method!=='POST')redirect('?page=dashboard');$q=db()->prepare('INSERT INTO venues(name,address,capacity,description) VALUES(?,?,?,?)');$q->execute([trim($_POST['name']??''),trim($_POST['address']??''),(int)($_POST['capacity']??0),trim($_POST['description']??'')]);flash('success','Lieu ajouté.');redirect('?page=dashboard');

case 'event-add':
    $u=require_role('admin','organizer');if($method!=='POST')redirect('?page=dashboard');
    $q=db()->prepare('INSERT INTO events(title,description,event_date,start_time,end_time,max_capacity,venue_id,organizer_id) VALUES(?,?,?,?,?,?,?,?)');
    $q->execute([trim($_POST['title']??''),trim($_POST['description']??''),$_POST['event_date']??'',$_POST['start_time']??'',$_POST['end_time']??'',(int)($_POST['max_capacity']??0),(int)($_POST['venue_id']??0),$u['id']]);flash('success','Événement créé.');redirect('?page=dashboard');

default:
    http_response_code(404);page_header('Page introuvable');echo '<h1>404 - Page introuvable</h1>';page_footer();
}
} catch (Throwable $ex) {
    http_response_code(500);
    page_header('Erreur'); echo '<h1>Une erreur est survenue</h1><p>Vérifiez la connexion à la base de données et le schéma SQL.</p>';
    if (getenv('APP_DEBUG')==='true') echo '<pre>'.e($ex->getMessage()).'</pre>';
    page_footer();
}
