document.addEventListener('DOMContentLoaded', () => {
  const rentalsTable = document.querySelector('#rentals-section .data-table');
  const vehiclesTable = document.querySelector('#vehicles-section .data-table');
  const addVehicleForm = document.querySelector('#add-vehicle-section form');

  // 1. Rental requests: Valider / Refuser / Clôturer
  if (rentalsTable) {
    rentalsTable.addEventListener('click', (e) => {
      const btn = e.target.closest('button');
      if (!btn) return;

      const row = btn.closest('tr');
      if (!row || !row.children[5]) return;
      const statusCell = row.children[5]; // 6th column: Statut
      const action = btn.textContent.trim();

      if (action === 'Valider') {
        row.dataset.status = 'active';
        statusCell.innerHTML = '<span class="badge badge-info badge-dot">En cours</span>';
        btn.parentElement.innerHTML = '<button type="button" class="btn btn-outline btn-sm">Clôturer</button>';
      } else if (action === 'Refuser') {
        if (!confirm('Voulez-vous vraiment refuser cette demande ?')) return;
        row.dataset.status = 'done';
        statusCell.innerHTML = '<span class="badge badge-danger">Refusée</span>';
        btn.parentElement.innerHTML = '<span class="muted-note">Refusée</span>';
      } else if (action === 'Clôturer') {
        if (!confirm('Clôturer cette location comme terminée ?')) return;
        row.dataset.status = 'done';
        statusCell.innerHTML = '<span class="badge badge-success">Terminée</span>';
        btn.parentElement.innerHTML = '<span class="muted-note">Archivée</span>';
      }
    });
  }

  // 2. Owner's vehicles: Supprimer confirmation
  if (vehiclesTable) {
    vehiclesTable.addEventListener('click', (e) => {
      const btn = e.target.closest('button');
      if (!btn) return;

      const action = btn.textContent.trim();
      const row = btn.closest('tr');
      if (!row || !row.children[1]) return;

      if (action === 'Supprimer') {
        const model = row.children[1].textContent.trim();
        if (confirm(`Supprimer définitivement "${model}" ?`)) {
          row.remove();
        }
      }
    });
  }

  // 3. Add-vehicle form: complete validation with focus
  if (addVehicleForm) {
    addVehicleForm.addEventListener('submit', (e) => {
      const modelInput = document.getElementById('v-model');
      const plateInput = document.getElementById('v-plate');
      const yearInput = document.getElementById('v-year');
      const priceInput = document.getElementById('v-price');
      const seatsInput = document.getElementById('v-seats');

      const model = modelInput ? modelInput.value.trim() : '';
      const plate = plateInput ? plateInput.value.trim() : '';
      const year = yearInput ? Number(yearInput.value) : 0;
      const price = priceInput ? Number(priceInput.value) : 0;
      const seats = seatsInput ? Number(seatsInput.value) : 0;

      if (!model) {
        e.preventDefault();
        alert('Veuillez renseigner le modèle du véhicule.');
        modelInput?.focus();
        return;
      }

      if (!plate) {
        e.preventDefault();
        alert('Veuillez renseigner l’immatriculation du véhicule.');
        plateInput?.focus();
        return;
      }

      if (year < 2015 || year > 2027) {
        e.preventDefault();
        alert('Veuillez saisir une année comprise entre 2015 et 2027.');
        yearInput?.focus();
        return;
      }

      if (!price || price < 100) {
        e.preventDefault();
        alert('Le tarif journalier doit être d’au moins 100 DH.');
        priceInput?.focus();
        return;
      }

      if (seats < 2 || seats > 9) {
        e.preventDefault();
        alert('Le nombre de places doit être compris entre 2 et 9.');
        seatsInput?.focus();
      }
    });
  }
});
