document.addEventListener('DOMContentLoaded', () => {
  // 1. Login page: show ?error=... message from the URL
  const params = new URLSearchParams(window.location.search);
  const errorBox = document.getElementById('login-error');
  const errorMessage = params.get('error');

  if (errorBox && errorMessage) {
    errorBox.textContent = errorMessage;
    errorBox.style.display = 'block';
  }

  // 2. Register page: check that password and confirmation match
  const regPassword = document.getElementById('reg-password');
  const regConfirm = document.getElementById('reg-password-confirm');

  if (regPassword && regConfirm) {
    const regForm = regPassword.closest('form');

    regForm.addEventListener('submit', (e) => {
      if (regPassword.value !== regConfirm.value) {
        e.preventDefault();
        alert('Les mots de passe ne correspondent pas.');
        regConfirm.focus();
      }
    });
  }

  // 3. My rentals page: confirm before canceling a pending reservation
  const rentalsTable = document.querySelector('.data-table');

  if (rentalsTable && window.location.pathname.includes('my-rentals')) {
    rentalsTable.addEventListener('click', (e) => {
      const btn = e.target.closest('button');
      if (!btn || btn.textContent.trim() !== 'Annuler') return;

      if (!confirm('Voulez-vous vraiment annuler cette réservation ?')) return;

      const row = btn.closest('tr');
      row.dataset.status = 'cancelled';
      row.children[4].innerHTML = '<span class="badge badge-danger">Annulée</span>';
      btn.parentElement.innerHTML = '<span class="muted-note">Annulée</span>';
    });
  }
});
