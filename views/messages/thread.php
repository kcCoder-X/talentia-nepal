<?php use Talentia\Auth; use Talentia\Csrf;
/** @var array $other */ /** @var array $messages */ ?>
<section class="container chat" data-other-id="<?= (int)$other['id'] ?>">
  <header class="chat-head">
    <a href="/messages" class="btn btn-ghost">← Inbox</a>
    <h1>
      <a href="/profile/<?= (int)$other['id'] ?>"><?= e($other['name']) ?></a>
      <span class="role-pill role-<?= e($other['role']) ?>"><?= e(ucfirst($other['role'])) ?></span>
    </h1>
  </header>

  <div id="chat-log" class="chat-log">
    <?php foreach ($messages as $m): ?>
      <div class="msg <?= (int)$m['from_user'] === (int)Auth::id() ? 'me' : 'them' ?>" data-id="<?= (int)$m['id'] ?>">
        <p><?= nl2br(e($m['body'])) ?></p>
        <span class="muted"><?= e(date('M j, H:i', strtotime($m['created_at']))) ?></span>
      </div>
    <?php endforeach; ?>
  </div>

  <form id="chat-form" class="chat-form" method="post" action="/messages/<?= (int)$other['id'] ?>/send" autocomplete="off">
    <?= Csrf::field() ?>
    <textarea name="body" rows="2" maxlength="2000" placeholder="Type a message..." required></textarea>
    <button class="btn btn-primary">Send</button>
  </form>
</section>

<script>
(function(){
  const log  = document.getElementById('chat-log');
  const form = document.getElementById('chat-form');
  const otherId = document.querySelector('.chat').dataset.otherId;
  const meId = <?= (int)Auth::id() ?>;
  let lastId = Math.max(0, ...[...log.querySelectorAll('.msg')].map(n => +n.dataset.id || 0));
  const scroll = () => { log.scrollTop = log.scrollHeight; };
  scroll();

  function render(m){
    const div = document.createElement('div');
    div.className = 'msg ' + (m.from_user == meId ? 'me' : 'them');
    div.dataset.id = m.id;
    div.innerHTML = '<p></p><span class="muted"></span>';
    div.querySelector('p').textContent = m.body;
    div.querySelector('span').textContent = new Date(m.created_at.replace(' ','T')).toLocaleString();
    log.appendChild(div);
    if (m.id > lastId) lastId = m.id;
  }

  async function poll(){
    try {
      const r = await fetch('/messages/' + otherId + '/poll?since=' + lastId, {headers:{'Accept':'application/json'}});
      const j = await r.json();
      if (j.messages && j.messages.length){ j.messages.forEach(render); scroll(); }
    } catch(e){}
  }
  setInterval(poll, 2500);

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const fd = new FormData(form);
    fd.append('ajax','1');
    const body = (fd.get('body')||'').toString().trim();
    if (!body) return;
    await fetch(form.action, {method:'POST', body: fd});
    form.reset();
    poll();
  });
})();
</script>
