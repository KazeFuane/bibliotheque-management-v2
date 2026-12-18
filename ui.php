<?php function esc($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');} ?>
<link rel="stylesheet" href="assets/app.css"><link rel="stylesheet" href="assets/modern.css?v=2">
<link rel="stylesheet" href="assets/floating-assistant.css"><link rel="stylesheet" href="assets/chat-modern.css?v=3">
<meta name="ai-csrf" content="<?= esc($_SESSION['csrf'] ?? '') ?>">
<meta name="ai-session" content="<?= esc(hash('sha256', session_id() . ($_SESSION['user'] ?? 'guest'))) ?>">
<script src="assets/floating-assistant.js?v=2" defer></script>

<?php if(isAdmin()): ?>
<script>window.addEventListener('load',()=>{const nav=document.querySelector('nav');if(nav){const a=document.createElement('a');a.href='ai-settings.php';a.textContent='Paramètres IA';nav.append(a);}const panel=document.querySelector('#ai-panel');if(panel){const a=document.createElement('a');a.href='ai-settings.php';a.textContent='⚙ Paramètres IA';a.style.cssText='display:block;padding:8px 16px;color:#115e59;font-size:12px';panel.append(a);}});</script>
<?php endif; ?>


<script>window.addEventListener('load',()=>{document.querySelectorAll('nav a').forEach(a=>{if(new URL(a.href).pathname===location.pathname)a.setAttribute('aria-current','page');});});</script>

