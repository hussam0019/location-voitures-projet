document.addEventListener('DOMContentLoaded', () => {
  const startInput = document.getElementById('start_date');
  const endInput = document.getElementById('end_date');
  const dailyPriceEl = document.getElementById('daily-price');
  const optionBoxes = document.querySelectorAll('input[name="options[]"]');

  const summaryDays = document.getElementById('summary-days');
  const summaryBase = document.getElementById('summary-base');
  const summaryOptions = document.getElementById('summary-options');
  const summaryTotal = document.getElementById('summary-total');

  if (!startInput || !endInput || !dailyPriceEl) return;

  const dailyPrice = Number(dailyPriceEl.dataset.price) || 0;

  function formatDH(amount) {
    return `${Math.round(amount).toLocaleString('fr-FR')} DH`;
  }

  function updateSummary() {
    if (!startInput.value || !endInput.value) {
      summaryDays.textContent = '0 jour(s)';
      summaryBase.textContent = '0 DH';
      summaryOptions.textContent = '0 DH';
      summaryTotal.textContent = '0 DH';
      return;
    }

    const start = new Date(startInput.value);
    const end = new Date(endInput.value);
    const days = Math.max(0, Math.ceil((end - start) / (1000 * 60 * 60 * 24)));

    if (days === 0) {
      summaryDays.textContent = '0 jour(s)';
      summaryBase.textContent = '0 DH';
      summaryOptions.textContent = '0 DH';
      summaryTotal.textContent = '0 DH';
      return;
    }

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

  startInput.addEventListener('change', updateSummary);
  endInput.addEventListener('change', updateSummary);
  optionBoxes.forEach((box) => box.addEventListener('change', updateSummary));
});
