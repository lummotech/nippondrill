import { initAdminSidebar } from '../utils/admin-sidebar';

function openModal(id) {
  const modal = document.getElementById(id);
  if (!modal) return;
  modal.classList.remove('hidden');
  document.body.classList.add('overflow-hidden');
}

function closeAllModals() {
  ['kotoba-form-modal', 'kotoba-import-modal'].forEach((id) => {
    const modal = document.getElementById(id);
    if (modal) modal.classList.add('hidden');
  });
  document.body.classList.remove('overflow-hidden');
}

function openCreateModal() {
  const app = document.getElementById('admin-kotoba-app');
  const form = document.getElementById('kotoba-crud-form');
  const methodInput = document.getElementById('kotoba-form-method');
  const titleEl = document.getElementById('kotoba-modal-title');
  const submitEl = document.getElementById('kotoba-form-submit');

  if (!app || !form) return;

  form.action = app.dataset.storeUrl || '/admin/kotoba';
  if (methodInput) methodInput.value = 'POST';
  if (titleEl) titleEl.textContent = 'Tambah Kotoba Baru';
  if (submitEl) submitEl.textContent = 'Simpan Kotoba';

  form.reset();
  const activeCheckbox = document.getElementById('input-kotoba-active');
  if (activeCheckbox) activeCheckbox.checked = true;

  openModal('kotoba-form-modal');
  document.getElementById('input-kotoba-word')?.focus();
}

function openEditModal(data) {
  const app = document.getElementById('admin-kotoba-app');
  const form = document.getElementById('kotoba-crud-form');
  const methodInput = document.getElementById('kotoba-form-method');
  const titleEl = document.getElementById('kotoba-modal-title');
  const submitEl = document.getElementById('kotoba-form-submit');

  if (!app || !form || !data?.id) return;

  const baseUrl = (app.dataset.updateBaseUrl || '/admin/kotoba').replace(/\/+$/, '');
  const queryString = window.location.search || '';
  form.action = `${baseUrl}/${data.id}${queryString}`;

  if (methodInput) methodInput.value = 'PUT';
  if (titleEl) titleEl.textContent = `Edit Kotoba: ${data.word}`;
  if (submitEl) submitEl.textContent = 'Simpan Perubahan';

  const setVal = (id, val) => {
    const el = document.getElementById(id);
    if (el) el.value = val ?? '';
  };

  setVal('input-kotoba-word', data.word);
  setVal('input-kotoba-category', data.category);
  setVal('input-kotoba-reading', data.reading);
  setVal('input-kotoba-romaji', data.romaji);
  setVal('input-kotoba-meaning', data.meaning);
  setVal('input-kotoba-ex-jp', data.example_jp);
  setVal('input-kotoba-ex-id', data.example_id);

  const activeCheckbox = document.getElementById('input-kotoba-active');
  if (activeCheckbox) activeCheckbox.checked = Boolean(data.is_active);

  openModal('kotoba-form-modal');
  document.getElementById('input-kotoba-word')?.focus();
}

export function initAdminKotobaPage() {
  initAdminSidebar();

  document.addEventListener('click', (event) => {
    if (event.target.closest('[data-open-kotoba-create]')) {
      openCreateModal();
      return;
    }

    if (event.target.closest('[data-open-kotoba-import]')) {
      openModal('kotoba-import-modal');
      return;
    }

    const editBtn = event.target.closest('[data-edit-kotoba]');
    if (editBtn) {
      try {
        const parsed = JSON.parse(editBtn.getAttribute('data-edit-kotoba') || '{}');
        openEditModal(parsed);
      } catch {
        // Ignore invalid payload
      }
      return;
    }

    if (event.target.closest('[data-close-kotoba-modal]')) {
      closeAllModals();
      return;
    }

    if (event.target.id === 'kotoba-form-modal' || event.target.id === 'kotoba-import-modal') {
      closeAllModals();
    }
  });

  document.addEventListener('submit', (event) => {
    const form = event.target.closest('[data-confirm-delete]');
    if (!form) return;
    const msg = form.getAttribute('data-confirm-delete') || 'Yakin ingin menghapus data ini?';
    if (!window.confirm(msg)) {
      event.preventDefault();
    }
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      closeAllModals();
    }
  });
}
