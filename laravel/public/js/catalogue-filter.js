document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('catalogue-filters-form');
  if (!form) return;

  const selects = form.querySelectorAll('select');
  selects.forEach((select) => {
    select.addEventListener('change', () => {
      form.submit();
    });
  });

  const maxPriceInput = document.getElementById('filter-max-price');
  if (maxPriceInput) {
    maxPriceInput.addEventListener('change', () => {
      if (maxPriceInput.value && Number(maxPriceInput.value) < 0) {
        maxPriceInput.value = '';
      }
      form.submit();
    });
  }
});
