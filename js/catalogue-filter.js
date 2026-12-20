document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('catalogue-filters-form');
  const grid = document.querySelector('.vehicles-grid');
  const sortSelect = document.getElementById('sort-vehicles');
  const countEl = document.querySelector('.results-count strong');

  const categoryInput = document.getElementById('filter-category');
  const brandInput = document.getElementById('filter-brand');
  const fuelInput = document.getElementById('filter-fuel');
  const transmissionInput = document.getElementById('filter-transmission');
  const maxPriceInput = document.getElementById('filter-max-price');

  if (!form || !grid) return;

  const cards = Array.from(grid.querySelectorAll('.vehicle-card'));

  // Remove spaces and "DH" to turn "1 050 DH" into the number 1050
  function getPrice(card) {
    const text = card.querySelector('.price-amount')?.textContent || '0';
    return Number(text.replace(/[^\d]/g, '')) || 0;
  }

  // Extract the 4-digit year from "Renault • 2024 • Par Amine"
  function getYear(card) {
    const text = card.querySelector('.vehicle-brand')?.textContent || '';
    const match = text.match(/\b(20\d{2})\b/);
    return match ? Number(match[1]) : 0;
  }

  // Normalize accents/case so "Électrique" matches "electrique"
  function normalize(str) {
    return str
      .toLowerCase()
      .normalize('NFD')
      .replace(/[\u0300-\u036f]/g, '')
      .trim();
  }

  function filterVehicles() {
    const category = normalize(categoryInput.value);
    const brand = normalize(brandInput.value);
    const fuel = normalize(fuelInput.value);
    const transmission = normalize(transmissionInput.value);
    const maxPrice = Number(maxPriceInput.value) || Infinity;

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
    const mode = sortSelect.value;

    const sorted = [...cards].sort((a, b) => {
      if (mode === 'price_asc') return getPrice(a) - getPrice(b);
      if (mode === 'price_desc') return getPrice(b) - getPrice(a);
      if (mode === 'year_desc') return getYear(b) - getYear(a);
      return 0;
    });

    sorted.forEach((card) => grid.appendChild(card));
  }

  // Prevent the form from reloading the page on submit
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    filterVehicles();
  });

  // Reset shows all cards again (setTimeout waits for inputs to actually clear)
  form.addEventListener('reset', () => {
    setTimeout(filterVehicles, 0);
  });

  // Live sort when the dropdown changes
  if (sortSelect) {
    sortSelect.addEventListener('change', sortVehicles);
  }
});
