document.addEventListener('DOMContentLoaded', () => {
  // 1. Confirm before deleting a vehicle (forms with @method('DELETE'))
  const deleteInputs = document.querySelectorAll('form input[name="_method"][value="DELETE"]');
  deleteInputs.forEach((input) => {
    const form = input.closest('form');
    form.addEventListener('submit', (e) => {
      if (!confirm('Supprimer définitivement ce véhicule ?')) {
        e.preventDefault();
      }
    });
  });

  // 2. Confirm before refusing a booking request
  const refuseInputs = document.querySelectorAll('form input[name="status"][value="cancelled"]');
  refuseInputs.forEach((input) => {
    const form = input.closest('form');
    form.addEventListener('submit', (e) => {
      if (!confirm('Voulez-vous vraiment refuser cette demande de réservation ?')) {
        e.preventDefault();
      }
    });
  });

  // 3. Auto-hide success alert after 4 seconds
  const successAlert = document.querySelector('.alert-success');
  if (successAlert) {
    setTimeout(() => {
      successAlert.style.display = 'none';
    }, 4000);
  }
});
