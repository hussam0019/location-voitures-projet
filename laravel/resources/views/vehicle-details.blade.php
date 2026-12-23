<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $vehicle->brand?->name }} {{ $vehicle->model }} — AutoLoc</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('css/catalogue.css') }}">
  <script src="{{ asset('js/booking-calculator.js') }}?v={{ filemtime(public_path('js/booking-calculator.js')) }}" defer></script>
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

      <input type="checkbox" id="nav-toggle-check" class="nav-toggle-check" aria-hidden="true">
      <label for="nav-toggle-check" class="nav-toggle" id="nav-toggle" aria-label="Ouvrir le menu">
        <span class="nav-toggle-bar"></span>
        <span class="nav-toggle-bar"></span>
        <span class="nav-toggle-bar"></span>
      </label>

      <div class="nav-menu">
        <nav class="nav-links" aria-label="Navigation principale">
          <a href="{{ route('home') }}">Accueil</a>
          <a href="{{ route('catalogue') }}" class="active">Catalogue</a>
          @auth
            <a href="{{ route('rentals.index') }}">Mes locations</a>
            <a href="{{ route('owner.dashboard') }}">Mes voitures</a>
          @endauth
        </nav>

        <div class="nav-actions">
          @auth
            <span class="nav-user-name">{{ Auth::user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
              @csrf
              <button type="submit" class="btn btn-outline btn-sm">Déconnexion</button>
            </form>
          @else
            <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Connexion</a>
            <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Créer un compte</a>
          @endauth
        </div>
      </div>
    </div>
  </header>

  <main class="container">
    <nav class="breadcrumb" aria-label="Fil d'Ariane">
      <a href="{{ route('home') }}">Accueil</a>
      <span>/</span>
      <a href="{{ route('catalogue') }}">Catalogue</a>
      <span>/</span>
      <span>{{ $vehicle->brand?->name }} {{ $vehicle->model }}</span>
    </nav>

    @if ($errors->any())
      <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif

    <div class="details-layout">
      <div>
        @if ($vehicle->image_url)
          <div class="card" style="overflow: hidden; margin-bottom: 1.5rem;">
            <img src="{{ asset($vehicle->image_url) }}" alt="{{ $vehicle->brand?->name }} {{ $vehicle->model }}" style="width: 100%; max-height: 420px; object-fit: cover; display: block;">
          </div>
        @endif

        <div class="card">
          <div class="card-body">
            <div class="details-header-row">
              <div>
                <h1>{{ $vehicle->brand?->name }} {{ $vehicle->model }}</h1>
                <p class="vehicle-brand">
                  {{ $vehicle->category?->name }}
                  @if ($vehicle->agency)
                    • {{ $vehicle->agency->name }} ({{ $vehicle->agency->city }})
                  @endif
                </p>
              </div>
              @php
                $vehicleStatusLabel = match ($vehicle->status) {
                  'available' => 'Disponible',
                  'rented' => 'Loué',
                  'maintenance' => 'Maintenance',
                  'unavailable' => 'Indisponible',
                  default => ucfirst($vehicle->status),
                };
                $fuelLabel = match ($vehicle->fuel_type) {
                  'petrol' => 'Essence',
                  'diesel' => 'Diesel',
                  'hybrid' => 'Hybride',
                  'electric' => 'Électrique',
                  default => ucfirst($vehicle->fuel_type),
                };
                $transLabel = match ($vehicle->transmission) {
                  'manual' => 'Manuelle',
                  'automatic' => 'Automatique',
                  default => ucfirst($vehicle->transmission),
                };
              @endphp
              <span class="badge {{ $vehicle->status === 'available' ? 'badge-success' : 'badge-info' }} badge-dot">
                {{ $vehicleStatusLabel }}
              </span>
            </div>

            @if ($vehicle->description)
              <p style="margin: 1rem 0;">{{ $vehicle->description }}</p>
            @endif

            <div class="details-specs-grid">
              <div class="spec-box">
                <div class="spec-box-label">Carburant</div>
                <div class="spec-box-value">{{ $fuelLabel }}</div>
              </div>
              <div class="spec-box">
                <div class="spec-box-label">Transmission</div>
                <div class="spec-box-value">{{ $transLabel }}</div>
              </div>
              <div class="spec-box">
                <div class="spec-box-label">Places</div>
                <div class="spec-box-value">{{ $vehicle->seats_count }} places</div>
              </div>
              <div class="spec-box">
                <div class="spec-box-label">Année</div>
                <div class="spec-box-value">{{ $vehicle->year }}</div>
              </div>
              <div class="spec-box">
                <div class="spec-box-label">Kilométrage</div>
                <div class="spec-box-value">{{ number_format($vehicle->mileage, 0, ',', ' ') }} km</div>
              </div>
              <div class="spec-box">
                <div class="spec-box-label">Immatriculation</div>
                <div class="spec-box-value">{{ $vehicle->registration_plate }}</div>
              </div>
            </div>
          </div>
        </div>

        <section class="card reviews-section" aria-label="Avis clients">
          <div class="card-body">
            <div class="reviews-header">
              <h2>Avis des locataires ({{ $vehicle->reviews->count() }})</h2>
              @if ($vehicle->reviews->count())
                <span class="badge badge-warning">★ {{ number_format($vehicle->reviews->avg('rating'), 1) }} / 5</span>
              @endif
            </div>
            <div>
              @forelse ($vehicle->reviews as $review)
                <div class="review-item">
                  <div class="review-header">
                    <div class="review-author">
                      <span class="review-avatar">{{ strtoupper(substr($review->user?->name ?? 'U', 0, 2)) }}</span>
                      <strong>{{ $review->user?->name ?? 'Client' }}</strong>
                    </div>
                    <span class="review-stars">{{ str_repeat('★', $review->rating) }}</span>
                  </div>
                  @if ($review->comment)
                    <p class="review-text">{{ $review->comment }}</p>
                  @endif
                </div>
              @empty
                <p>Aucun avis pour ce véhicule pour le moment.</p>
              @endforelse
            </div>
          </div>
        </section>
      </div>

      <aside class="booking-card" aria-label="Formulaire de réservation">
        <div class="booking-price-header">
          <div>
            <span class="price-amount" id="daily-price" data-price="{{ $vehicle->daily_price }}">{{ number_format($vehicle->daily_price, 0, ',', ' ') }} DH</span>
            <span class="price-period">/ jour</span>
          </div>
          <span class="badge badge-info">Caution : 3 000 DH</span>
        </div>

        <form action="{{ route('rentals.store', $vehicle->id) }}" method="POST" id="booking-form">
          @csrf

          <div id="booking-error" class="alert alert-danger" role="alert" style="display: none; margin-bottom: 0.75rem;"></div>

          <div class="form-group booking-form-row">
            <label for="start_date" class="form-label">Date de début</label>
            <input type="date" id="start_date" name="start_date" value="{{ old('start_date') }}" class="form-control" required>
          </div>

          <div class="form-group booking-form-row">
            <label for="end_date" class="form-label">Date de fin</label>
            <input type="date" id="end_date" name="end_date" value="{{ old('end_date') }}" class="form-control" required>
          </div>

          <p class="form-label">Options facultatives</p>
          <div class="booking-options">
            @foreach ($options as $option)
              <label class="option-row">
                <span class="form-check">
                  <input type="checkbox" name="options[]" value="{{ $option->id }}" data-option-price="{{ $option->daily_price }}">
                  {{ $option->name }}
                </span>
                <span class="option-price-tag">+{{ number_format($option->daily_price, 0, ',', ' ') }} DH / j</span>
              </label>
            @endforeach
          </div>

          <div class="price-summary">
            <div class="summary-row">
              <span>Durée estimée</span>
              <strong id="summary-days">0 jour(s)</strong>
            </div>
            <div class="summary-row">
              <span>Location véhicule</span>
              <span id="summary-base">0 DH</span>
            </div>
            <div class="summary-row">
              <span>Options</span>
              <span id="summary-options">0 DH</span>
            </div>
            <div class="summary-row">
              <span>Caution (remboursable)</span>
              <span>3 000 DH</span>
            </div>
            <div class="summary-total">
              <span>Total estimé</span>
              <span id="summary-total">0 DH</span>
            </div>
          </div>

          @auth
            @if (Auth::id() === $vehicle->agency?->owner_id)
              <div class="alert alert-info" role="alert" style="margin-bottom: 0.75rem;">
                C'est votre véhicule. Vous ne pouvez pas le réserver.
              </div>
              <a href="{{ route('owner.dashboard') }}" class="btn btn-outline btn-lg btn-block">
                Gérer mes véhicules
              </a>
            @else
              <button type="submit" class="btn btn-primary btn-lg btn-block">
                Confirmer la réservation
                <svg class="icon-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
              </button>
            @endif
          @else
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg btn-block">Connectez-vous pour réserver</a>
          @endauth
        </form>
      </aside>
    </div>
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
