document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('catalogue-filters-form');
  if (!form) return;

  const selects = form.querySelectorAll('select');
  selects.forEach((select) => {
    select.addEventListener('change', () => {
      form.submit();
    });
  });
});
