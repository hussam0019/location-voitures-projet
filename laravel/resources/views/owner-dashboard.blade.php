<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Espace propriétaire — AutoLoc</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('css/catalogue.css') }}">
  <script src="{{ asset('js/admin.js') }}?v={{ filemtime(public_path('js/admin.js')) }}" defer></script>
</head>
<body>
  <header class="navbar" id="main-navbar">
    <div class="container navbar-inner">
      <a href="{{ route('home') }}" class="brand-logo">
        <span class="brand-icon" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/></svg>
        </span>
        Auto<span>Loc</span>
      </a>

      <div class="nav-menu">
        <nav class="nav-links" aria-label="Navigation principale">
          <a href="{{ route('home') }}">Accueil</a>
          <a href="{{ route('catalogue') }}">Catalogue</a>
          <a href="{{ route('rentals.index') }}">Mes locations</a>
          <a href="{{ route('owner.dashboard') }}" class="active">Mes voitures</a>
        </nav>

        <div class="nav-actions">
          <span class="nav-user-name">{{ Auth::user()->name }}</span>
          <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="btn btn-outline btn-sm">Déconnexion</button>
          </form>
        </div>
      </div>
    </div>
  </header>

  <section class="page-banner">
    <div class="container">
      <h1>{{ $agency ? $agency->name : 'Devenir propriétaire' }}</h1>
      <p>{{ $agency ? $agency->city . ' — Gérez vos véhicules et validez les réservations reçues.' : 'Créez votre point de retrait pour commencer à louer vos propres voitures.' }}</p>
    </div>
  </section>

  <main class="container" style="padding: 2rem 0 3rem;">
    @if (session('success'))
      <div class="alert alert-success" role="alert" style="margin-bottom: 1.5rem;">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
      <div class="alert alert-danger" role="alert" style="margin-bottom: 1.5rem;">{{ $errors->first() }}</div>
    @endif

    @if (!$agency)
      <div class="card" style="max-width: 640px; margin: 0 auto;">
        <div class="card-body">
          <h2>Activer mon espace propriétaire</h2>
          <p class="vehicle-brand" style="margin-bottom: 1.25rem;">Renseignez vos coordonnées de remise des clés. Vous pourrez toujours louer les voitures des autres membres.</p>

          <form action="{{ route('owner.agency.store') }}" method="POST">
            @csrf
            <div class="form-group" style="margin-bottom: 1rem;">
              <label for="agency-name" class="form-label">Nom de votre agence / profil</label>
              <input type="text" id="agency-name" name="name" value="{{ old('name') }}" class="form-control" placeholder="Ex : Auto Amine Marrakech" required>
            </div>
            <div class="form-row-2" style="margin-bottom: 1rem;">
              <div class="form-group">
                <label for="agency-city" class="form-label">Ville</label>
                <input type="text" id="agency-city" name="city" value="{{ old('city') }}" class="form-control" placeholder="Ex : Marrakech" required>
              </div>
              <div class="form-group">
                <label for="agency-phone" class="form-label">Téléphone</label>
                <input type="tel" id="agency-phone" name="phone" value="{{ old('phone', Auth::user()->phone) }}" class="form-control" placeholder="0600000000" pattern="[0-9]{10}" minlength="10" maxlength="10" inputmode="numeric" title="Le numéro doit contenir exactement 10 chiffres." required>
              </div>
            </div>
            <div class="form-group" style="margin-bottom: 1rem;">
              <label for="agency-address" class="form-label">Adresse</label>
              <input type="text" id="agency-address" name="address" value="{{ old('address') }}" class="form-control" placeholder="Ex : Guéliz, Avenue Mohammed V" required>
            </div>
            <div class="form-group" style="margin-bottom: 1.25rem;">
              <label for="agency-email" class="form-label">Email de contact (optionnel)</label>
              <input type="email" id="agency-email" name="email" value="{{ old('email', Auth::user()->email) }}" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary btn-lg btn-block">Créer mon espace propriétaire</button>
          </form>
        </div>
      </div>
    @else
      <div class="card" style="margin-bottom: 2rem;">
        <div class="card-body">
          <h2 style="margin-bottom: 1rem;">Ajouter un véhicule</h2>
          <form action="{{ route('owner.vehicles.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-row-2" style="margin-bottom: 1rem;">
              <div class="form-group">
                <label for="v-brand" class="form-label">Marque</label>
                <select id="v-brand" name="brand_id" class="form-control" required>
                  @foreach ($brands as $brand)
                    <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="form-group">
                <label for="v-category" class="form-label">Catégorie</label>
                <select id="v-category" name="category_id" class="form-control" required>
                  @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="form-row-2" style="margin-bottom: 1rem;">
              <div class="form-group">
                <label for="v-model" class="form-label">Modèle</label>
                <input type="text" id="v-model" name="model" value="{{ old('model') }}" class="form-control" placeholder="Ex : Clio 5" required>
              </div>
              <div class="form-group">
                <label for="v-plate" class="form-label">Immatriculation</label>
                <input type="text" id="v-plate" name="registration_plate" value="{{ old('registration_plate') }}" class="form-control" placeholder="Ex : 12345-A-1" required>
              </div>
            </div>

            <div class="form-row-2" style="margin-bottom: 1rem;">
              <div class="form-group">
                <label for="v-year" class="form-label">Année</label>
                <input type="number" id="v-year" name="year" value="{{ old('year', 2024) }}" class="form-control" min="1990" max="2027" required>
              </div>
              <div class="form-group">
                <label for="v-price" class="form-label">Prix / jour (DH)</label>
                <input type="number" id="v-price" name="daily_price" value="{{ old('daily_price') }}" class="form-control" min="0" step="10" required>
              </div>
            </div>

            <div class="form-row-2" style="margin-bottom: 1rem;">
              <div class="form-group">
                <label for="v-fuel" class="form-label">Carburant</label>
                <select id="v-fuel" name="fuel_type" class="form-control" required>
                  <option value="petrol">Essence</option>
                  <option value="diesel">Diesel</option>
                  <option value="hybrid">Hybride</option>
                  <option value="electric">Électrique</option>
                </select>
              </div>
              <div class="form-group">
                <label for="v-trans" class="form-label">Transmission</label>
                <select id="v-trans" name="transmission" class="form-control" required>
                  <option value="manual">Manuelle</option>
                  <option value="automatic">Automatique</option>
                </select>
              </div>
            </div>

            <div class="form-row-2" style="margin-bottom: 1rem;">
              <div class="form-group">
                <label for="v-seats" class="form-label">Places</label>
                <input type="number" id="v-seats" name="seats_count" value="{{ old('seats_count', 5) }}" class="form-control" min="1" max="15" required>
              </div>
              <div class="form-group">
                <label for="v-mileage" class="form-label">Kilométrage</label>
                <input type="number" id="v-mileage" name="mileage" value="{{ old('mileage', 0) }}" class="form-control" min="0" required>
              </div>
            </div>

            <div class="form-group" style="margin-bottom: 1rem;">
              <label for="v-desc" class="form-label">Description (optionnel)</label>
              <input type="text" id="v-desc" name="description" value="{{ old('description') }}" class="form-control" placeholder="État, équipements...">
            </div>

            <div class="form-group" style="margin-bottom: 1rem;">
              <label for="v-image" class="form-label">Photo du véhicule (optionnel — JPG, PNG ou WEBP, max 4 Mo)</label>
              <input type="file" id="v-image" name="image" class="form-control" accept="image/jpeg,image/png,image/webp">
              <img id="v-image-preview" alt="Aperçu du véhicule" style="display: none; margin-top: 0.75rem; max-width: 260px; max-height: 160px; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0;">
            </div>

            <button type="submit" class="btn btn-primary">Publier le véhicule</button>
          </form>
        </div>
      </div>

      <h2 style="margin-bottom: 1rem;">Mes véhicules ({{ $vehicles->count() }})</h2>
      @forelse ($vehicles as $vehicle)
        <article class="card" style="margin-bottom: 1rem;">
          <div class="card-body" style="display: flex; justify-content: space-between; align-items: center; gap: 1rem; flex-wrap: wrap;">
            <div>
              <h3>{{ $vehicle->brand?->name }} {{ $vehicle->model }} ({{ $vehicle->year }})</h3>
              <p class="vehicle-brand">{{ $vehicle->category?->name }} • {{ $vehicle->registration_plate }} • {{ number_format($vehicle->daily_price, 0, ',', ' ') }} DH / jour</p>
            </div>
            <div style="display: flex; gap: 0.5rem; align-items: center;">
              <a href="{{ route('vehicles.show', $vehicle->id) }}" class="btn btn-outline btn-sm">Voir</a>
              <form action="{{ route('owner.vehicles.destroy', $vehicle->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline btn-sm">Supprimer</button>
              </form>
            </div>
          </div>
        </article>
      @empty
        <p style="margin-bottom: 2rem;">Vous n'avez encore publié aucun véhicule.</p>
      @endforelse

      <h2 style="margin: 2rem 0 1rem;">Demandes de réservation reçues ({{ $incomingRentals->count() }})</h2>
      @forelse ($incomingRentals as $rental)
        <article class="card" style="margin-bottom: 1rem;">
          <div class="card-body">
            <div class="details-header-row">
              <div>
                <h3>{{ $rental->vehicle?->brand?->name }} {{ $rental->vehicle?->model }} — {{ $rental->user?->name }}</h3>
                <p class="vehicle-brand">
                  Réf : {{ $rental->reference }} • Du {{ $rental->start_date->format('d/m/Y') }} au {{ $rental->end_date->format('d/m/Y') }} • {{ number_format($rental->total_price, 0, ',', ' ') }} DH
                </p>
              </div>
              @php
                $rentalStatusLabel = match ($rental->status) {
                  'pending' => 'En attente',
                  'confirmed' => 'Confirmée',
                  'active' => 'En cours',
                  'completed' => 'Terminée',
                  'cancelled' => 'Annulée',
                  default => ucfirst($rental->status),
                };
              @endphp
              <span class="badge {{ $rental->status === 'confirmed' || $rental->status === 'completed' ? 'badge-success' : 'badge-info' }} badge-dot">
                {{ $rentalStatusLabel }}
              </span>
            </div>

            @if ($rental->status === 'pending')
              <div style="margin-top: 0.75rem; display: flex; gap: 0.5rem;">
                <form action="{{ route('owner.rentals.status', $rental->id) }}" method="POST">
                  @csrf
                  <input type="hidden" name="status" value="confirmed">
                  <button type="submit" class="btn btn-primary btn-sm">Confirmer</button>
                </form>
                <form action="{{ route('owner.rentals.status', $rental->id) }}" method="POST">
                  @csrf
                  <input type="hidden" name="status" value="cancelled">
                  <button type="submit" class="btn btn-outline btn-sm">Refuser</button>
                </form>
              </div>
            @endif
          </div>
        </article>
      @empty
        <p>Aucune demande de réservation reçue pour le moment.</p>
      @endforelse
    @endif
  </main>

  <footer class="footer footer-compact">
    <div class="container">
      <div class="footer-bottom">
        <span>&copy; 2026 AutoLoc — Tous droits réservés.</span>
        <span>Marrakech • Casablanca • Rabat</span>
      </div>
    </div>
  </footer>
</body>
</html>
