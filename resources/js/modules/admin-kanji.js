import { initAdminSidebar } from '../utils/admin-sidebar';

function openModal(id) {
  const modal = document.getElementById(id);
  if (!modal) return;
  modal.classList.remove('hidden');
  document.body.classList.add('overflow-hidden');
}

function closeAllModals() {
  ['kanji-form-modal', 'kanji-import-modal'].forEach((id) => {
    const modal = document.getElementById(id);
    if (modal) modal.classList.add('hidden');
  });
  document.body.classList.remove('overflow-hidden');
}

function openCreateModal() {
  const app = document.getElementById('admin-kanji-app');
  const form = document.getElementById('kanji-crud-form');
  const methodInput = document.getElementById('kanji-form-method');
  const titleEl = document.getElementById('kanji-modal-title');
  const submitEl = document.getElementById('kanji-form-submit');

  if (!app || !form) return;

  form.action = app.dataset.storeUrl || '/admin/kanji';
  if (methodInput) methodInput.value = 'POST';
  if (titleEl) titleEl.textContent = 'Tambah Kanji Baru';
  if (submitEl) submitEl.textContent = 'Simpan Kanji';

  form.reset();
  const activeCheckbox = document.getElementById('input-kanji-active');
  if (activeCheckbox) activeCheckbox.checked = true;

  openModal('kanji-form-modal');
  document.getElementById('input-kanji-char')?.focus();
}

function openEditModal(kanjiData) {
  const app = document.getElementById('admin-kanji-app');
  const form = document.getElementById('kanji-crud-form');
  const methodInput = document.getElementById('kanji-form-method');
  const titleEl = document.getElementById('kanji-modal-title');
  const submitEl = document.getElementById('kanji-form-submit');

  if (!app || !form || !kanjiData?.id) return;

  const baseUrl = (app.dataset.updateBaseUrl || '/admin/kanji').replace(/\/+$/, '');
  const queryString = window.location.search || '';
  form.action = `${baseUrl}/${kanjiData.id}${queryString}`;

  if (methodInput) methodInput.value = 'PUT';
  if (titleEl) titleEl.textContent = `Edit Kanji: ${kanjiData.character}`;
  if (submitEl) submitEl.textContent = 'Simpan Perubahan';

  const setVal = (id, val) => {
    const el = document.getElementById(id);
    if (el) el.value = val ?? '';
  };

  setVal('input-kanji-char', kanjiData.character);
  setVal('input-kanji-level', kanjiData.level);
  setVal('input-kanji-meaning', kanjiData.meaning);
  setVal('input-kanji-on', kanjiData.onyomi);
  setVal('input-kanji-kun', kanjiData.kunyomi);
  setVal('input-kanji-example', kanjiData.example_word);

  const activeCheckbox = document.getElementById('input-kanji-active');
  if (activeCheckbox) activeCheckbox.checked = Boolean(kanjiData.is_active);

  openModal('kanji-form-modal');
  document.getElementById('input-kanji-char')?.focus();
}

export function initAdminKanjiPage() {
  initAdminSidebar();

  document.addEventListener('click', (event) => {
    if (event.target.closest('[data-open-kanji-create]')) {
      openCreateModal();
      return;
    }

    if (event.target.closest('[data-open-kanji-import]')) {
      openModal('kanji-import-modal');
      return;
    }

    const editBtn = event.target.closest('[data-edit-kanji]');
    if (editBtn) {
      try {
        const parsed = JSON.parse(editBtn.getAttribute('data-edit-kanji') || '{}');
        openEditModal(parsed);
      } catch {
        // Ignore invalid payload
      }
      return;
    }

    if (event.target.closest('[data-close-kanji-modal]')) {
      closeAllModals();
      return;
    }

    if (event.target.id === 'kanji-form-modal' || event.target.id === 'kanji-import-modal') {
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
