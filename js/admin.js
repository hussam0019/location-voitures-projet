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

      if (action === 'Supprimer') {
        const model = row.children[1].textContent.trim();
        if (confirm(`Supprimer définitivement "${model}" ?`)) {
          row.remove();
        }
      }
    });
  }

  // 3. Add-vehicle form: basic validation
  if (addVehicleForm) {
    addVehicleForm.addEventListener('submit', (e) => {
      const model = document.getElementById('v-model').value.trim();
      const plate = document.getElementById('v-plate').value.trim();
      const price = Number(document.getElementById('v-price').value);

      if (!model || !plate || price < 100) {
        e.preventDefault();
        alert('Veuillez renseigner le modèle, l’immatriculation et un tarif d’au moins 100 DH.');
      }
    });
  }
});
