// Client-side guard before submit: type + size
(function () {
  const form = document.getElementById('upload-form');
  if (!form) return;
  const input = form.querySelector('input[name="video"]');
  form.addEventListener('submit', (e) => {
    const f = input.files && input.files[0];
    if (!f) return;
    if (f.type !== 'video/mp4') {
      e.preventDefault();
      alert('Please choose an MP4 video.');
      return;
    }
    if (f.size > 100 * 1024 * 1024) {
      e.preventDefault();
      alert('Video must be 100 MB or smaller.');
    }
  });
})();
