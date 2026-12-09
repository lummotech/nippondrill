const SELECT_ACTIVE_CLASS =
  'text-[11px] leading-4 font-label rounded-full py-1 pl-2.5 pr-7 border cursor-pointer focus:ring-1 focus:ring-light-primary transition-colors bg-success/10 border-success/30 text-success';

const SELECT_MAINTENANCE_CLASS =
  'text-[11px] leading-4 font-label rounded-full py-1 pl-2.5 pr-7 border cursor-pointer focus:ring-1 focus:ring-light-primary transition-colors bg-warning/10 border-warning/40 text-warning';

let toastTimer = null;

function showAdminToast(message, isError = false) {
  const toast = document.getElementById('admin-status-toast');
  if (!toast) return;

  toast.textContent = message;
  toast.className = isError
    ? 'fixed bottom-4 right-4 z-50 max-w-[360px] px-4 py-3 rounded-lg border border-light-error/40 bg-light-error-container text-light-on-error-container shadow-lg font-label text-label-md flex items-center gap-2'
    : 'fixed bottom-4 right-4 z-50 max-w-[360px] px-4 py-3 rounded-lg border border-light-outline-variant bg-light-inverse-surface text-light-inverse-on-surface shadow-lg font-label text-label-md flex items-center gap-2';

  if (toastTimer) clearTimeout(toastTimer);
  toastTimer = setTimeout(() => {
    toast.classList.add('hidden');
  }, 2600);
}

function applySelectAppearance(selectEl, status) {
  const isMaint = status === 'maintenance';
  selectEl.className = isMaint ? SELECT_MAINTENANCE_CLASS : SELECT_ACTIVE_CLASS;

  const slug = selectEl.dataset.moduleSlug;
  if (slug) {
    const dot = document.querySelector(`[data-status-dot="${slug}"]`);
    if (dot) {
      dot.className = `w-2 h-2 rounded-full ${isMaint ? 'bg-warning' : 'bg-success'}`;
    }
  }
}

export function initAdminSidebar() {
  const sidebar = document.getElementById('admin-sidebar');
  const backdrop = document.getElementById('admin-sidebar-backdrop');
  const openBtn = document.querySelector('[data-open-admin-sidebar]');

  if (!sidebar) return;

  function setOpen(open) {
    sidebar.classList.toggle('-translate-x-full', !open);
    if (backdrop) {
      backdrop.classList.toggle('hidden', !open);
    }
    if (openBtn) {
      openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    }
    document.body.classList.toggle('overflow-hidden', open);
  }

  document.addEventListener('click', (event) => {
    if (event.target.closest('[data-open-admin-sidebar]')) {
      setOpen(true);
      return;
    }

    if (event.target.closest('[data-close-admin-sidebar]')) {
      setOpen(false);
    }
  });

  document.addEventListener('change', async (event) => {
    const select = event.target.closest('[data-module-status-select]');
    if (!select) return;

    const url = select.dataset.statusUrl;
    const nextStatus = select.value;
    const prevStatus = nextStatus === 'maintenance' ? 'active' : 'maintenance';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    select.disabled = true;
    applySelectAppearance(select, nextStatus);

    const slug = select.dataset.moduleSlug;
    const statusDot = slug ? document.querySelector(`[data-status-dot="${slug}"]`) : null;
    if (statusDot) {
      statusDot.className = 'w-2 h-2 rounded-full bg-light-primary animate-ping';
    }

    try {
      const response = await fetch(url, {
        method: 'PATCH',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
          'X-CSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify({ status: nextStatus }),
      });

      if (!response.ok) {
        throw new Error(`HTTP ${response.status}`);
      }

      const data = await response.json();
      applySelectAppearance(select, nextStatus);
      showAdminToast(data.message || 'Status modul berhasil diperbarui.');
    } catch {
      select.value = prevStatus;
      applySelectAppearance(select, prevStatus);
      showAdminToast('Gagal menyimpan status modul. Coba lagi.', true);
    } finally {
      select.disabled = false;
    }
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && !sidebar.classList.contains('-translate-x-full')) {
      setOpen(false);
    }
  });
}
