export function initDevLoginPage() {
  document.addEventListener('click', (event) => {
    const toggleBtn = event.target.closest('[data-toggle-password]');
    if (!toggleBtn) return;

    const input = document.getElementById('password');
    const icon = document.getElementById('password-eye-icon');
    if (!input) return;

    const isPassword = input.type === 'password';
    input.type = isPassword ? 'text' : 'password';
    toggleBtn.setAttribute('aria-label', isPassword ? 'Sembunyikan password' : 'Tampilkan password');
    if (icon) {
      icon.textContent = isPassword ? 'visibility_off' : 'visibility';
    }
  });
}
