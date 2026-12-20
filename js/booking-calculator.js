document.addEventListener('DOMContentLoaded', () => {
  // 1. Grab the elements we need from the page
  const startInput = document.getElementById('start_date');
  const endInput = document.getElementById('end_date');
  const dailyPriceEl = document.getElementById('daily-price');
  const optionBoxes = document.querySelectorAll('input[name="options[]"]');

  const summaryDays = document.getElementById('summary-days');
  const summaryBase = document.getElementById('summary-base');
  const summaryOptions = document.getElementById('summary-options');
  const summaryTotal = document.getElementById('summary-total');
  const errorBox = document.getElementById('booking-error');

  // Stop safely if this script is loaded on a page without the booking form
  if (!startInput || !endInput || !dailyPriceEl) return;

  const dailyPrice = Number(dailyPriceEl.dataset.price) || 0;

  // Format a number like 1200 into "1 200 DH"
  function formatDH(amount) {
    return `${Math.round(amount).toLocaleString('fr-FR')} DH`;
  }

  function resetSummary() {
    summaryDays.textContent = '0 jour(s)';
    summaryBase.textContent = '0 DH';
    summaryOptions.textContent = '0 DH';
    summaryTotal.textContent = '0 DH';
  }

  function updateSummary() {
    // Hide any previous error
    if (errorBox) {
      errorBox.style.display = 'none';
      errorBox.textContent = '';
    }

    if (!startInput.value || !endInput.value) {
      resetSummary();
      return;
    }

    const start = new Date(startInput.value);
    const end = new Date(endInput.value);
    const diffMs = end - start;
    const days = Math.ceil(diffMs / (1000 * 60 * 60 * 24));

    if (days <= 0) {
      resetSummary();
      if (errorBox) {
        errorBox.textContent = 'La date de fin doit être après la date de début.';
        errorBox.style.display = 'block';
      }
      return;
    }

    // Sum checked options (price per day)
    let optionsPerDay = 0;
    optionBoxes.forEach((box) => {
      if (box.checked) {
        optionsPerDay += Number(box.dataset.optionPrice) || 0;
      }
    });

    const baseCost = days * dailyPrice;
    const optionsCost = days * optionsPerDay;

    summaryDays.textContent = `${days} jour(s)`;
    summaryBase.textContent = formatDH(baseCost);
    summaryOptions.textContent = formatDH(optionsCost);
    summaryTotal.textContent = formatDH(baseCost + optionsCost);
  }

  // 2. Run updateSummary whenever the user changes dates or options
  startInput.addEventListener('change', updateSummary);
  endInput.addEventListener('change', updateSummary);
  optionBoxes.forEach((box) => {
    box.addEventListener('change', updateSummary);
  });
});
