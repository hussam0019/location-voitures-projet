document.addEventListener('DOMContentLoaded', () => {
  // Get the catalogue filter form and exit if it's not on this page
  const form = document.getElementById('catalogue-filters-form');
  if (!form) return;

  // Auto-submit the filter form whenever a dropdown changes
  const selects = form.querySelectorAll('select');
  selects.forEach((select) => {
    select.addEventListener('change', () => {
      form.submit();
    });
  });

  // Clear negative max prices and submit when the price input changes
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
