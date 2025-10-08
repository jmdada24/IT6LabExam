const API = {
  courses: '/backend/api/courses.php',
  students: '/backend/api/students.php',
};

async function apiGet(url) {
  const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
  return res.json();
}

async function apiPost(url, data) {
  const res = await fetch(url, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
    body: JSON.stringify(data),
  });
  return res.json();
}

async function apiPut(url, data) {
  const res = await fetch(url, {
    method: 'PUT',
    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
    body: JSON.stringify(data),
  });
  return res.json();
}

async function apiDelete(url) {
  const res = await fetch(url, { method: 'DELETE', headers: { 'Accept': 'application/json' } });
  return res.json();
}

// Legacy function for inline status (keep for compatibility)
function setStatus(el, type, msg) {
  el.textContent = msg;
  el.classList.remove('hidden', 'error', 'success');
  el.classList.add(type === 'error' ? 'error' : 'success');
  setTimeout(() => el.classList.add('hidden'), 2200);
}

// Toast notification system
function showToast(title, message = '', type = 'info') {
  const container = document.getElementById('toast-container') || createToastContainer();
  
  const icons = {
    success: '✓',
    error: '✕',
    info: 'ℹ'
  };

  const toast = document.createElement('div');
  toast.className = `toast ${type}`;
  toast.innerHTML = `
    <div class="toast-icon">${icons[type]}</div>
    <div class="toast-content">
      <p class="toast-title">${title}</p>
      ${message ? `<p class="toast-message">${message}</p>` : ''}
    </div>
    <button class="toast-close" aria-label="Close">×</button>
  `;

  const closeBtn = toast.querySelector('.toast-close');
  closeBtn.addEventListener('click', () => removeToast(toast));

  container.appendChild(toast);

  setTimeout(() => removeToast(toast), 4000);
}

function createToastContainer() {
  const container = document.createElement('div');
  container.id = 'toast-container';
  container.className = 'toast-container';
  document.body.appendChild(container);
  return container;
}

function removeToast(toast) {
  toast.classList.add('removing');
  setTimeout(() => toast.remove(), 300);
}

// Confirmation Modal
function showConfirmModal(title, message, onConfirm, confirmText = 'Delete', cancelText = 'Cancel') {
  return new Promise((resolve) => {
    const overlay = document.createElement('div');
    overlay.className = 'modal-overlay';
    
    overlay.innerHTML = `
      <div class="modal">
        <div class="modal-header">
          <div class="modal-icon danger">⚠</div>
          <div>
            <h3 class="modal-title">${title}</h3>
            <p class="modal-message">${message}</p>
          </div>
        </div>
        <div class="modal-actions">
          <button class="modal-cancel">${cancelText}</button>
          <button class="danger modal-confirm">${confirmText}</button>
        </div>
      </div>
    `;

    const closeModal = (confirmed) => {
      overlay.classList.add('closing');
      setTimeout(() => {
        overlay.remove();
        resolve(confirmed);
        if (confirmed && onConfirm) onConfirm();
      }, 200);
    };

    overlay.querySelector('.modal-cancel').addEventListener('click', () => closeModal(false));
    overlay.querySelector('.modal-confirm').addEventListener('click', () => closeModal(true));
    
    // Close on overlay click
    overlay.addEventListener('click', (e) => {
      if (e.target === overlay) closeModal(false);
    });

    // Close on Escape key
    const escapeHandler = (e) => {
      if (e.key === 'Escape') {
        closeModal(false);
        document.removeEventListener('keydown', escapeHandler);
      }
    };
    document.addEventListener('keydown', escapeHandler);

    document.body.appendChild(overlay);
  });
}