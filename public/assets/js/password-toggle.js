document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.password-field-wrap').forEach(function (wrap) {
    const input = wrap.querySelector('input');
    if (!input) return;

    const eye = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.964-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>';
    const eyeOff = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.584 10.587a2.25 2.25 0 0 0 3.182 3.182M9.363 5.365A9.466 9.466 0 0 1 12 5.25c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639a9.774 9.774 0 0 1-4.082 4.915M6.228 6.228A9.776 9.776 0 0 0 2.036 11.68a1.012 1.012 0 0 0 0 .639 9.774 9.774 0 0 0 4.083 4.915c1.64.95 3.57 1.455 5.881 1.455 1.126 0 2.2-.16 3.213-.46"/></svg>';

    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'toggle-password';
    btn.setAttribute('aria-label', 'Tampilkan kata sandi');
    btn.innerHTML = eye;
    wrap.appendChild(btn);

    btn.addEventListener('click', function () {
      const isHidden = input.type === 'password';
      input.type = isHidden ? 'text' : 'password';
      btn.innerHTML = isHidden ? eyeOff : eye;
      btn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });
  });
});
