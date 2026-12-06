document.addEventListener('DOMContentLoaded', () => {
  const params = new URLSearchParams(window.location.search);
  const errorBox = document.getElementById('login-error');
  const errorMessage = params.get('error');

  if (errorBox && errorMessage) {
    errorBox.textContent = errorMessage;
    errorBox.style.display = 'block';
  }
});
