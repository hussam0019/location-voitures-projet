document.addEventListener('DOMContentLoaded', () => {
  // Password confirmation check on the register page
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
});
