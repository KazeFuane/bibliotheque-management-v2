<?php
require 'config.php';require_once 'gemini-settings-store.php';
header('Cache-Control: no-store');
if(empty($_SESSION['user'])){header('Location: login.php');exit;}
if(!isAdmin()){http_response_code(403);exit('Accès réservé aux administrateurs.');}
$notice='';$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    if(!is_string($_POST['csrf']??null)||!hash_equals($_SESSION['csrf'],$_POST['csrf'])){http_response_code(403);exit('Requête non autorisée.');}
    $action=$_POST['action']??'';
    if($action==='save'){
        $key=is_string($_POST['key']??null)?trim($_POST['key']):'';
        if(!preg_match('/^[A-Za-z0-9_.-]{20,200}$/D',$key))$error='Collez une clé Gemini valide. La clé existante est conservée.';
        else {try{saveGeminiKey($key);$_SESSION['ai_notice']='Clé Gemini enregistrée. Vous pouvez maintenant tester la connexion.';header('Location: ai-settings.php');exit;}catch(Throwable $e){$error='Impossible d’enregistrer la clé sur le serveur.';}}
    } elseif($action==='test'){
        $pastedKey=is_string($_POST['key']??null)?trim($_POST['key']):'';
        if($pastedKey!==''){
            if(!preg_match('/^[A-Za-z0-9_.-]{20,200}$/D',$pastedKey)) $error='Collez une clé Gemini valide. La clé existante est conservée.';
            else {try{saveGeminiKey($pastedKey);}catch(Throwable $e){$error='Impossible d’enregistrer la clé sur le serveur.';}}
        }
        $key=$error===''?geminiKey():'';
        if(!$key)$error=$error?:'Collez votre clé dans le champ ci-dessous, puis cliquez sur Tester la connexion.';
        else {
            $ch=curl_init('https://generativelanguage.googleapis.com/v1beta/openai/chat/completions');
            curl_setopt_array($ch,[CURLOPT_POST=>true,CURLOPT_RETURNTRANSFER=>true,CURLOPT_CONNECTTIMEOUT=>10,CURLOPT_TIMEOUT=>40,CURLOPT_HTTPHEADER=>['Content-Type: application/json','Authorization: Bearer '.$key],CURLOPT_POSTFIELDS=>json_encode(['model'=>getenv('GEMINI_MODEL')?:'gemini-3.5-flash-lite','messages'=>[['role'=>'user','content'=>'Réponds uniquement OK.']],'max_tokens'=>64])]);
            $raw=curl_exec($ch);$status=curl_getinfo($ch,CURLINFO_HTTP_CODE);curl_close($ch);
            $data=json_decode($raw?:'{}',true);
            if($status===200 && !empty($data['choices'][0]['message']['content']))$notice='Connexion Gemini réussie. Votre assistant est prêt.';
            else $error=match($status){401,403=>'Clé refusée. Vérifiez la clé et les autorisations du projet Google AI Studio.',429=>'Quota Gemini atteint. Vérifiez les limites de votre projet puis réessayez.',404=>'Le modèle configuré n’est pas disponible pour ce projet.',0=>'Connexion à Google impossible ou trop lente. Réessayez.',default=>'Gemini n’a pas fourni de réponse. Vérifiez votre projet Google AI Studio.'};
        }
    }
}
$notice=$notice?:($_SESSION['ai_notice']??'');unset($_SESSION['ai_notice']);$configured=geminiKey()!=='';
?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Paramètres IA</title><?php include 'ui.php';?></head><body><header><h1>Paramètres IA</h1><nav><a href="index.php">Accueil</a><a href="liste.php">Catalogue</a><a href="logout.php">Déconnexion</a></nav></header><main class="container" style="max-width:720px"><h2>Configurer Gemini</h2><p style="margin-bottom:20px">État · <strong><?= $configured?'Clé configurée':'Clé manquante' ?></strong></p>
<?php if($notice):?><p role="status" style="padding:16px;background:#dcfce7;border-radius:12px;margin-bottom:20px"><?=esc($notice)?></p><?php endif;?>
<?php if($error):?><p role="alert" style="padding:16px;background:#fee2e2;border-radius:12px;margin-bottom:20px"><?=esc($error)?></p><?php endif;?>
<p style="margin-bottom:24px">Créez votre clé dans <a href="https://aistudio.google.com/api-keys" target="_blank" rel="noopener noreferrer" style="text-decoration:underline">Google AI Studio</a>, puis collez-la ci-dessous. Utilisez un projet au niveau gratuit pour bénéficier du quota gratuit.</p>
<form method="post"><input type="hidden" name="csrf" value="<?=esc($_SESSION['csrf'])?>"><label for="gemini-key">Clé API Gemini</label><input id="gemini-key" name="key" type="password" autocomplete="new-password" minlength="20" maxlength="200" placeholder="<?= $configured?'Une clé est enregistrée. Laissez vide pour la tester.':'Collez votre clé ici' ?>"><div style="display:flex;gap:12px;flex-wrap:wrap"><button class="btn" type="submit" name="action" value="save"><?= $configured?'Remplacer la clé':'Enregistrer la clé' ?></button><button class="btn" type="submit" name="action" value="test">Tester la connexion</button></div><p style="font-size:13px;margin-top:12px">Le test enregistre automatiquement la clé collée avant de vérifier la connexion.</p></form>
<p style="font-size:13px;color:#64748b;margin-top:24px">La clé reste dans un fichier privé du serveur, hors du site et du dépôt Git. Elle n’est jamais réaffichée. Le test envoie une courte requête à Gemini et utilise votre quota. Aucun redémarrage nécessaire.</p></main></body></html>



