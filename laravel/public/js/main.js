document.addEventListener('DOMContentLoaded', () => {
  // Enforce digits-only (max 10) on the registration phone input
  const regPhone = document.getElementById('reg-phone');
  if (regPhone) {
    regPhone.addEventListener('input', () => {
      regPhone.value = regPhone.value.replace(/\D/g, '').slice(0, 10);
    });
  }

  // Password confirmation & phone length check on the register page
  const regPassword = document.getElementById('reg-password');
  const regConfirm = document.getElementById('reg-password-confirm');

  if (regPassword && regConfirm) {
    const regForm = regPassword.closest('form');
    if (regForm) {
      regForm.addEventListener('submit', (e) => {
        if (regPhone && !/^\d{10}$/.test(regPhone.value)) {
          e.preventDefault();
          alert('Le numéro de téléphone doit contenir exactement 10 chiffres.');
          regPhone.focus();
          return;
        }

        if (regPassword.value !== regConfirm.value) {
          e.preventDefault();
          alert('Les mots de passe ne correspondent pas.');
          regConfirm.focus();
        }
      });
    }
  }
});
