document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('catalogue-filters-form');
  const grid = document.querySelector('.vehicles-grid');
  const sortSelect = document.getElementById('sort-vehicles');
  const countEl = document.querySelector('.results-count strong');

  const startInput = document.getElementById('filter-start');
  const endInput = document.getElementById('filter-end');
  const categoryInput = document.getElementById('filter-category');
  const brandInput = document.getElementById('filter-brand');
  const fuelInput = document.getElementById('filter-fuel');
  const transmissionInput = document.getElementById('filter-transmission');
  const maxPriceInput = document.getElementById('filter-max-price');
  const catRadios = document.querySelectorAll('input[name="cat-filter"]');

  if (!form || !grid) return;

  const cards = Array.from(grid.querySelectorAll('.vehicle-card'));

  function toISODate(date) {
    const y = date.getFullYear();
    const m = String(date.getMonth() + 1).padStart(2, '0');
    const d = String(date.getDate()).padStart(2, '0');
    return `${y}-${m}-${d}`;
  }

  function addDays(date, amount) {
    const next = new Date(date.getFullYear(), date.getMonth(), date.getDate());
    next.setDate(next.getDate() + amount);
    return next;
  }

  // Keep catalogue date inputs valid (no past dates, return after departure)
  if (startInput && endInput) {
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    startInput.min = toISODate(today);
    endInput.min = toISODate(addDays(today, 1));

    startInput.addEventListener('change', () => {
      if (startInput.value) {
        const [y, m, d] = startInput.value.split('-').map(Number);
        const startDate = new Date(y, m - 1, d);
        const minEnd = toISODate(addDays(startDate, 1));
        endInput.min = minEnd;
        if (endInput.value && endInput.value < minEnd) {
          endInput.value = '';
        }
      }
    });
  }

  function getPrice(card) {
    const text = card.querySelector('.price-amount')?.textContent || '0';
    return Number(text.replace(/[^\d]/g, '')) || 0;
  }

  function getYear(card) {
    const text = card.querySelector('.vehicle-brand')?.textContent || '';
    const match = text.match(/\b(20\d{2})\b/);
    return match ? Number(match[1]) : 0;
  }

  function normalize(str) {
    return (str || '')
      .toLowerCase()
      .normalize('NFD')
      .replace(/[\u0300-\u036f]/g, '')
      .trim();
  }

  function filterVehicles() {
    const category = normalize(categoryInput?.value);
    const brand = normalize(brandInput?.value);
    const fuel = normalize(fuelInput?.value);
    const transmission = normalize(transmissionInput?.value);
    const maxPriceValue = maxPriceInput?.value;
    const maxPrice = maxPriceValue ? Number(maxPriceValue) : Infinity;

    let visibleCount = 0;

    cards.forEach((card) => {
      const specs = card.querySelectorAll('.spec-item');
      const cardCategory = normalize(card.dataset.category || '');
      const cardBrandText = normalize(card.querySelector('.vehicle-brand')?.textContent || '');
      const cardFuel = normalize(specs[0]?.textContent || '');
      const cardTrans = normalize(specs[1]?.textContent || '');
      const cardPrice = getPrice(card);

      const matchesCategory = !category || cardCategory === category;
      const matchesBrand = !brand || cardBrandText.includes(brand);
      const matchesFuel = !fuel || cardFuel.includes(fuel);
      const matchesTrans = !transmission || cardTrans.includes(transmission);
      const matchesPrice = cardPrice <= maxPrice;

      const isVisible = matchesCategory && matchesBrand && matchesFuel && matchesTrans && matchesPrice;
      card.style.display = isVisible ? '' : 'none';
      if (isVisible) visibleCount++;
    });

    if (countEl) {
      countEl.textContent = visibleCount;
    }
  }

  function sortVehicles() {
    if (!sortSelect) return;
    const mode = sortSelect.value;

    const sorted = [...cards].sort((a, b) => {
      if (mode === 'price_asc') return getPrice(a) - getPrice(b);
      if (mode === 'price_desc') return getPrice(b) - getPrice(a);
      if (mode === 'year_desc') return getYear(b) - getYear(a);
      return 0;
    });

    sorted.forEach((card) => grid.appendChild(card));
  }

  // Sync quick category pills with the category select & live count
  catRadios.forEach((radio) => {
    radio.addEventListener('change', () => {
      if (!categoryInput) return;
      categoryInput.value = radio.id === 'cat-all' ? '' : radio.id.replace('cat-', '');
      filterVehicles();
    });
  });

  if (categoryInput) {
    categoryInput.addEventListener('change', () => {
      const targetId = categoryInput.value ? `cat-${categoryInput.value}` : 'cat-all';
      const targetRadio = document.getElementById(targetId);
      if (targetRadio) targetRadio.checked = true;
      filterVehicles();
    });
  }

  // Live filter when any dropdown or max price changes
  [brandInput, fuelInput, transmissionInput].forEach((el) => {
    if (el) el.addEventListener('change', filterVehicles);
  });

  if (maxPriceInput) {
    maxPriceInput.addEventListener('input', filterVehicles);
  }

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    filterVehicles();
  });

  form.addEventListener('reset', () => {
    setTimeout(() => {
      const allRadio = document.getElementById('cat-all');
      if (allRadio) allRadio.checked = true;
      filterVehicles();
    }, 0);
  });

  if (sortSelect) {
    sortSelect.addEventListener('change', sortVehicles);
  }

  sortVehicles();
});
