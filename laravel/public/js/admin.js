document.addEventListener('DOMContentLoaded', () => {
  // 0. Enforce digits-only (max 10) on the owner agency phone input
  const agencyPhone = document.getElementById('agency-phone');
  if (agencyPhone) {
    agencyPhone.addEventListener('input', () => {
      agencyPhone.value = agencyPhone.value.replace(/\D/g, '').slice(0, 10);
    });

    const agencyForm = agencyPhone.closest('form');
    if (agencyForm) {
      agencyForm.addEventListener('submit', (e) => {
        if (!/^\d{10}$/.test(agencyPhone.value)) {
          e.preventDefault();
          alert('Le numéro de téléphone doit contenir exactement 10 chiffres.');
          agencyPhone.focus();
        }
      });
    }
  }

  // 1. Live preview for the vehicle photo input
  const imageInput = document.getElementById('v-image');
  const imagePreview = document.getElementById('v-image-preview');

  if (imageInput && imagePreview) {
    imageInput.addEventListener('change', () => {
      const file = imageInput.files && imageInput.files[0];
      if (!file) {
        imagePreview.style.display = 'none';
        imagePreview.removeAttribute('src');
        return;
      }

      if (file.size > 4 * 1024 * 1024) {
        alert('L’image ne doit pas dépasser 4 Mo.');
        imageInput.value = '';
        imagePreview.style.display = 'none';
        imagePreview.removeAttribute('src');
        return;
      }

      const reader = new FileReader();
      reader.onload = (ev) => {
        imagePreview.src = ev.target.result;
        imagePreview.style.display = 'block';
      };
      reader.readAsDataURL(file);
    });
  }

  // 2. Validate the add-vehicle form before submitting
  const addVehicleForm = document.querySelector('form[action*="/owner/vehicles"]');
  if (addVehicleForm) {
    addVehicleForm.addEventListener('submit', (e) => {
      const modelInput = document.getElementById('v-model');
      const plateInput = document.getElementById('v-plate');
      const yearInput = document.getElementById('v-year');
      const priceInput = document.getElementById('v-price');
      const seatsInput = document.getElementById('v-seats');
      const mileageInput = document.getElementById('v-mileage');

      const model = modelInput ? modelInput.value.trim() : '';
      const plate = plateInput ? plateInput.value.trim() : '';
      const year = yearInput ? Number(yearInput.value) : 0;
      const price = priceInput ? Number(priceInput.value) : 0;
      const seats = seatsInput ? Number(seatsInput.value) : 0;
      const mileage = mileageInput ? Number(mileageInput.value) : 0;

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

      if (year < 1990 || year > 2027) {
        e.preventDefault();
        alert('Veuillez saisir une année comprise entre 1990 et 2027.');
        yearInput?.focus();
        return;
      }

      if (!price || price < 100) {
        e.preventDefault();
        alert('Le tarif journalier doit être d’au moins 100 DH.');
        priceInput?.focus();
        return;
      }

      if (seats < 1 || seats > 15) {
        e.preventDefault();
        alert('Le nombre de places doit être compris entre 1 et 15.');
        seatsInput?.focus();
        return;
      }

      if (mileage < 0) {
        e.preventDefault();
        alert('Le kilométrage ne peut pas être négatif.');
        mileageInput?.focus();
      }
    });
  }

  // 3. Confirm before deleting a vehicle (forms with @method('DELETE'))
  const deleteInputs = document.querySelectorAll('form input[name="_method"][value="DELETE"]');
  deleteInputs.forEach((input) => {
    const form = input.closest('form');
    if (!form) return;
    form.addEventListener('submit', (e) => {
      if (!confirm('Supprimer définitivement ce véhicule ?')) {
        e.preventDefault();
      }
    });
  });

  // 4. Confirm before refusing a booking request
  const refuseInputs = document.querySelectorAll('form input[name="status"][value="cancelled"]');
  refuseInputs.forEach((input) => {
    const form = input.closest('form');
    if (!form) return;
    form.addEventListener('submit', (e) => {
      if (!confirm('Voulez-vous vraiment refuser cette demande de réservation ?')) {
        e.preventDefault();
      }
    });
  });

  // 5. Auto-hide success alert after 4 seconds
  const successAlert = document.querySelector('.alert-success');
  if (successAlert) {
    setTimeout(() => {
      successAlert.style.display = 'none';
    }, 4000);
  }
});
