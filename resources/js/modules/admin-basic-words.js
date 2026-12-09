import { initAdminSidebar } from '../utils/admin-sidebar';

function openModal(id) {
  const modal = document.getElementById(id);
  if (!modal) return;
  modal.classList.remove('hidden');
  document.body.classList.add('overflow-hidden');
}

function closeAllModals() {
  ['word-form-modal', 'bulk-import-modal'].forEach((id) => {
    const modal = document.getElementById(id);
    if (modal) modal.classList.add('hidden');
  });
  document.body.classList.remove('overflow-hidden');
}

function openCreateModal() {
  const app = document.getElementById('admin-basic-words-app');
  const form = document.getElementById('word-crud-form');
  const methodInput = document.getElementById('word-form-method');
  const titleEl = document.getElementById('word-modal-title');
  const submitEl = document.getElementById('word-form-submit');

  if (!app || !form) return;

  form.action = app.dataset.storeUrl || '/admin/baca-kata';
  if (methodInput) methodInput.value = 'POST';
  if (titleEl) titleEl.textContent = 'Tambah Kata Baru';
  if (submitEl) submitEl.textContent = 'Simpan Kata';

  form.reset();
  const activeCheckbox = document.getElementById('input-is-active');
  if (activeCheckbox) activeCheckbox.checked = true;
  const labelInput = document.getElementById('input-length-label');
  if (labelInput) labelInput.value = '2 Suku Kata';

  openModal('word-form-modal');
  document.getElementById('input-word')?.focus();
}

function openEditModal(wordData) {
  const app = document.getElementById('admin-basic-words-app');
  const form = document.getElementById('word-crud-form');
  const methodInput = document.getElementById('word-form-method');
  const titleEl = document.getElementById('word-modal-title');
  const submitEl = document.getElementById('word-form-submit');

  if (!app || !form || !wordData?.id) return;

  const baseUrl = (app.dataset.updateBaseUrl || '/admin/baca-kata').replace(/\/+$/, '');
  const queryString = window.location.search || '';
  form.action = `${baseUrl}/${wordData.id}${queryString}`;

  if (methodInput) methodInput.value = 'PUT';
  if (titleEl) titleEl.textContent = `Edit Kata: ${wordData.word}`;
  if (submitEl) submitEl.textContent = 'Simpan Perubahan';

  const setVal = (id, val) => {
    const el = document.getElementById(id);
    if (el) el.value = val ?? '';
  };

  setVal('input-word', wordData.word);
  setVal('input-romaji', wordData.romaji);
  setVal('input-meaning', wordData.meaning);
  setVal('input-script', wordData.script);
  setVal('input-length-category', wordData.length_category);
  setVal('input-length-label', wordData.length_label);

  const activeCheckbox = document.getElementById('input-is-active');
  if (activeCheckbox) activeCheckbox.checked = Boolean(wordData.is_active);

  openModal('word-form-modal');
  document.getElementById('input-word')?.focus();
}

export function initAdminBasicWordsPage() {
  initAdminSidebar();

  document.addEventListener('click', (event) => {
    if (event.target.closest('[data-open-create-modal]')) {
      openCreateModal();
      return;
    }

    if (event.target.closest('[data-open-import-modal]')) {
      openModal('bulk-import-modal');
      return;
    }

    const editBtn = event.target.closest('[data-edit-word]');
    if (editBtn) {
      try {
        const parsed = JSON.parse(editBtn.getAttribute('data-edit-word') || '{}');
        openEditModal(parsed);
      } catch {
        // Ignore invalid payload
      }
      return;
    }

    if (event.target.closest('[data-close-admin-modal]')) {
      closeAllModals();
      return;
    }

    if (event.target.id === 'word-form-modal' || event.target.id === 'bulk-import-modal') {
      closeAllModals();
    }
  });

  document.addEventListener('change', (event) => {
    if (event.target.id === 'input-length-category') {
      const labelInput = document.getElementById('input-length-label');
      if (labelInput && (labelInput.value === '' || labelInput.value === '2 Suku Kata' || labelInput.value === '3+ Suku Kata')) {
        labelInput.value = event.target.value === 'short' ? '2 Suku Kata' : '3+ Suku Kata';
      }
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
