// Share button
document.addEventListener('click', async (e) => {
  const btn = e.target.closest('[data-share]');
  if (!btn) return;
  e.preventDefault();
  const url = btn.dataset.url || location.href;
  try {
    if (navigator.share) {
      await navigator.share({ title: document.title, url });
    } else {
      await navigator.clipboard.writeText(url);
      btn.textContent = 'Link copied!';
      setTimeout(() => (btn.textContent = 'Share'), 1500);
    }
  } catch {}
});
