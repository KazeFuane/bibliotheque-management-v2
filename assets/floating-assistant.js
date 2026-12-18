document.addEventListener('DOMContentLoaded', () => {
  const root = document.createElement('div');
  root.id = 'folio-assistant';
  root.innerHTML = `<button id="ai-toggle" type="button" aria-expanded="false" aria-controls="ai-panel" aria-label="Ouvrir l’assistant">Assistant</button>
    <section id="ai-panel" hidden aria-label="Assistant de lecture">
      <div class="ai-header"><span class="ai-avatar" aria-hidden="true">✦</span><div style="flex:1"><strong>Votre compagnon de lecture</strong><small>Avec Gemini · Pour les esprits curieux</small></div><button id="ai-close" type="button" aria-label="Fermer l’assistant">×</button></div>
      <div id="ai-messages" role="log" aria-live="polite"></div>
      <form id="ai-form"><label for="ai-input">Votre message</label><div class="ai-compose"><input id="ai-input" required maxlength="2000" autocomplete="off" placeholder="Une idée de lecture ?"><button id="ai-send" type="submit" aria-label="Envoyer le message">↑</button></div><small>Vérifiez les suggestions de l’IA.</small></form>
    </section>`;
  document.body.append(root);
  const toggle = root.querySelector('#ai-toggle'), panel = root.querySelector('#ai-panel');
  const input = root.querySelector('#ai-input'), send = root.querySelector('#ai-send'), log = root.querySelector('#ai-messages');
  const key = 'folio-chat-' + (document.querySelector('meta[name="ai-session"]')?.content || 'guest');
  let history = [];
  try { const stored=JSON.parse(sessionStorage.getItem(key)||'[]'); if(Array.isArray(stored)) history=stored.filter(x=>typeof x.text==='string').slice(-30); } catch {}
  function render(text, role) { const p=document.createElement('p');p.className=role==='user'?'ai-user':'ai-reply';p.textContent=text;log.append(p);log.scrollTop=log.scrollHeight; }
  function add(text,role){render(text,role);history.push({text,role});history=history.slice(-30);try{sessionStorage.setItem(key,JSON.stringify(history));}catch{}}
  if(history.length) history.forEach(x=>render(x.text,x.role)); else render('Bonjour ! Je peux vous aider à explorer le catalogue et choisir votre prochaine lecture.','assistant');
  function scrollToLatest(){requestAnimationFrame(()=>{log.scrollTop=log.scrollHeight;});}
  function open(value){panel.hidden=!value;toggle.setAttribute('aria-expanded',String(value));if(value){input.focus({preventScroll:true});scrollToLatest();}else toggle.focus({preventScroll:true});}
  if(!history.length){const suggestions=document.createElement('div');suggestions.className='ai-suggestions';['Un roman à découvrir','Quels genres avez-vous ?','Une lecture en français'].forEach(text=>{const button=document.createElement('button');button.type='button';button.textContent=text;button.onclick=()=>{input.value=text;root.querySelector('#ai-form').requestSubmit();suggestions.remove();};suggestions.append(button);});log.append(suggestions);}
  toggle.onclick=()=>open(panel.hidden);
  root.querySelector('#ai-close').onclick=()=>open(false);
  root.addEventListener('keydown',e=>{if(e.key==='Escape')open(false);});
  root.querySelector('#ai-form').onsubmit=async e=>{
    e.preventDefault();const message=input.value.trim();if(!message||send.disabled)return;
    add(message,'user');input.value='';send.disabled=true;send.textContent='…';log.setAttribute('aria-busy','true');
    const thinking=document.createElement('div');thinking.className='ai-thinking';thinking.textContent='Votre assistant explore les rayons…';thinking.setAttribute('role','status');log.append(thinking);scrollToLatest();
    const controller=new AbortController();const timeout=setTimeout(()=>controller.abort(),65000);
    try{const response=await fetch('assistant-api.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({message,csrf:document.querySelector('meta[name="ai-csrf"]')?.content}),signal:controller.signal});const data=await response.json();add(data.reply||data.error||'Réponse indisponible. Veuillez réessayer.','assistant');}
    catch{add('Connexion interrompue. Veuillez réessayer.','assistant');}
    finally{clearTimeout(timeout);thinking.remove();send.disabled=false;send.textContent='↑';log.setAttribute('aria-busy','false');if(!panel.hidden){input.focus({preventScroll:true});scrollToLatest();}}
  };
});

