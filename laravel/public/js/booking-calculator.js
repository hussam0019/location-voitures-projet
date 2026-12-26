function initBookingCalculator() {
  // Grab the booking form, inputs, summary elements, and stop if not on this page
  const form = document.getElementById('booking-form');
  const startInput = document.getElementById('start_date');
  const endInput = document.getElementById('end_date');
  const dailyPriceEl = document.getElementById('daily-price');
  const optionBoxes = document.querySelectorAll('input[name="options[]"]');

  const summaryDays = document.getElementById('summary-days');
  const summaryBase = document.getElementById('summary-base');
  const summaryOptions = document.getElementById('summary-options');
  const summaryTotal = document.getElementById('summary-total');
  const errorBox = document.getElementById('booking-error');

  if (!startInput || !endInput || !dailyPriceEl) return;

  const dailyPrice = Number(String(dailyPriceEl.dataset.price || '0').replace(',', '.')) || 0;

  // Date and currency formatting helpers (using local dates to avoid timezone shifts)
  function toISODate(date) {
    const y = date.getFullYear();
    const m = String(date.getMonth() + 1).padStart(2, '0');
    const d = String(date.getDate()).padStart(2, '0');
    return `${y}-${m}-${d}`;
  }

  function parseLocalDate(value) {
    const parts = String(value).split('-').map(Number);
    if (parts.length !== 3 || parts.some(Number.isNaN)) return null;
    return new Date(parts[0], parts[1] - 1, parts[2]);
  }

  function addDays(date, amount) {
    const next = new Date(date.getFullYear(), date.getMonth(), date.getDate());
    next.setDate(next.getDate() + amount);
    return next;
  }

  function formatDH(amount) {
    return `${Math.round(amount).toLocaleString('fr-FR')} DH`;
  }

  // Helpers to show/hide errors and reset the price summary to 0
  function showError(message) {
    if (!errorBox) return;
    errorBox.textContent = message;
    errorBox.style.display = 'block';
  }

  function clearError() {
    if (!errorBox) return;
    errorBox.textContent = '';
    errorBox.style.display = 'none';
  }

  function resetSummary() {
    if (summaryDays) summaryDays.textContent = '0 jour(s)';
    if (summaryBase) summaryBase.textContent = '0 DH';
    if (summaryOptions) summaryOptions.textContent = '0 DH';
    if (summaryTotal) summaryTotal.textContent = '0 DH';
  }

  // Block past dates and pre-fill today -> tomorrow when inputs are empty
  const today = new Date();
  today.setHours(0, 0, 0, 0);
  const todayISO = toISODate(today);
  const tomorrowISO = toISODate(addDays(today, 1));

  startInput.min = todayISO;
  endInput.min = tomorrowISO;

  if (!startInput.value) {
    startInput.value = todayISO;
  }
  if (!endInput.value) {
    const startDate = parseLocalDate(startInput.value) || today;
    endInput.value = toISODate(addDays(startDate, 1));
  }

  // Keep end date at least one day after the chosen start date
  function syncEndDateFromStart() {
    const startDate = parseLocalDate(startInput.value);
    if (!startDate) {
      endInput.min = tomorrowISO;
      return;
    }

    const minEndDate = addDays(startDate, 1);
    const minEndISO = toISODate(minEndDate);
    endInput.min = minEndISO;

    const endDate = parseLocalDate(endInput.value);
    if (!endDate || endDate <= startDate) {
      endInput.value = minEndISO;
    }
  }

  // Validate selected dates, calculate days + options, and update the total
  function updateSummary(autoAdjustEnd = false) {
    clearError();

    if (autoAdjustEnd) {
      syncEndDateFromStart();
    } else if (startInput.value) {
      const startDate = parseLocalDate(startInput.value);
      if (startDate) {
        endInput.min = toISODate(addDays(startDate, 1));
      }
    }

    if (!startInput.value || !endInput.value) {
      resetSummary();
      return false;
    }

    const start = parseLocalDate(startInput.value);
    const end = parseLocalDate(endInput.value);

    if (!start || !end) {
      resetSummary();
      return false;
    }

    if (start < today) {
      resetSummary();
      showError('La date de début ne peut pas être dans le passé.');
      return false;
    }

    const diffMs = end - start;
    const days = Math.round(diffMs / (1000 * 60 * 60 * 24));

    if (days <= 0) {
      resetSummary();
      showError('La date de fin doit être après la date de début.');
      return false;
    }

    let optionsPerDay = 0;
    optionBoxes.forEach((box) => {
      if (box.checked) {
        optionsPerDay += Number(String(box.dataset.optionPrice || '0').replace(',', '.')) || 0;
      }
    });

    const baseCost = days * dailyPrice;
    const optionsCost = days * optionsPerDay;

    if (summaryDays) summaryDays.textContent = `${days} jour(s)`;
    if (summaryBase) summaryBase.textContent = formatDH(baseCost);
    if (summaryOptions) summaryOptions.textContent = formatDH(optionsCost);
    if (summaryTotal) summaryTotal.textContent = formatDH(baseCost + optionsCost);

    return true;
  }

  // Recalculate live when dates or options change, and block invalid submits
  startInput.addEventListener('change', () => updateSummary(true));
  startInput.addEventListener('input', () => updateSummary(true));
  endInput.addEventListener('change', () => updateSummary(false));
  endInput.addEventListener('input', () => updateSummary(false));
  optionBoxes.forEach((box) => box.addEventListener('change', () => updateSummary(false)));

  if (form) {
    form.addEventListener('submit', (e) => {
      if (!updateSummary(false)) {
        e.preventDefault();
        if (!startInput.value) {
          showError('Veuillez choisir une date de début.');
          startInput.focus();
        } else if (!endInput.value) {
          showError('Veuillez choisir une date de fin.');
          endInput.focus();
        }
      }
    });
  }

  updateSummary(true);
}

// Run safely whether the DOM is still loading or already ready
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initBookingCalculator);
} else {
  initBookingCalculator();
}
