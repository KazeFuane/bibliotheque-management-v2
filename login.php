<?php

include 'config.php';
$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $login = trim($_POST['login']);
    $password = trim($_POST['password']);

    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE login=:login");
    $stmt->execute([':login' => $login]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user && password_verify($password, $user['password'])){
        session_regenerate_id(true);
        $_SESSION['user'] = $user['login'];
        $_SESSION['role'] = $user['role']; // Store role
        header("Location: index.php");
        exit;
    } else {
        $error = "Nom d'utilisateur ou mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Bienvenue · Folio</title><?php include 'ui.php'; ?></head><body class="login-page"><main class="login-shell"><section class="login-story"><div class="wordmark">folio<span>.</span></div><div><span class="eyebrow">Un espace pour vos histoires</span><h1>De grandes idées.<br>De belles lectures.</h1><p>Retrouvez votre collection, découvrez de nouveaux horizons et laissez votre curiosité vous guider.</p></div><div class="book-art" aria-hidden="true"><span>LES HISTOIRES</span><span>LA CURIOSITÉ</span><span>LES IDÉES</span></div><footer>VOTRE BIBLIOTHÈQUE, RÉINVENTÉE.</footer></section><section class="login-form-wrap"><span class="eyebrow" style="color:#63806a">Heureux de vous retrouver</span><h2>Votre prochain chapitre.</h2><p>Connectez-vous à votre bibliothèque.</p><?php if($error):?><div class="error-box" role="alert"><?=esc($error)?></div><?php endif;?><form method="post"><label for="login">Nom d’utilisateur</label><input id="login" type="text" name="login" autocomplete="username" placeholder="Votre identifiant" value="<?=esc($_POST['login']??'')?>" required><label for="password">Mot de passe</label><div class="password-wrap"><input id="password" type="password" name="password" autocomplete="current-password" placeholder="Votre mot de passe" required><button class="password-toggle" type="button" aria-controls="password" aria-pressed="false" onclick="const p=document.getElementById('password');const show=p.type==='password';p.type=show?'text':'password';this.textContent=show?'Masquer':'Afficher';this.setAttribute('aria-pressed',show)">Afficher</button></div><button type="submit" class="btn">Entrer dans ma bibliothèque &nbsp; →</button></form><div class="login-note">Votre collection. Vos découvertes. Votre espace.</div></section></main></body></html>

