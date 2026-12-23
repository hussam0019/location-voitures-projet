<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Catalogue des véhicules — AutoLoc</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('css/catalogue.css') }}">
  <script src="{{ asset('js/catalogue-filter.js') }}" defer></script>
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

  <section class="page-banner">
    <div class="container">
      <h1>Catalogue des véhicules</h1>
      <p>Parcourez les voitures proposées par nos membres, filtrez par catégorie et réservez en quelques clics.</p>
    </div>
  </section>

  <main class="container">
    <div class="catalogue-layout">
      <aside class="filters-panel" aria-label="Filtres de recherche">
        <div class="filters-header">
          <h2>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
            Filtres
          </h2>
          <a href="{{ route('catalogue') }}" class="filters-reset">Réinitialiser</a>
        </div>

        <form action="{{ route('catalogue') }}" method="GET" id="catalogue-filters-form" class="filters-form">
          <details class="filter-group" open>
            <summary>
              Catégorie &amp; Marque
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 12 15 18 9"/></svg>
            </summary>
            <div class="filter-group-fields">
              <div class="form-group">
                <label for="filter-category" class="form-label">Catégorie</label>
                <select id="filter-category" name="category" class="form-control">
                  <option value="">Toutes</option>
                  @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" {{ request('category') === $category->slug ? 'selected' : '' }}>
                      {{ $category->name }}
                    </option>
                  @endforeach
                </select>
              </div>

              <div class="form-group">
                <label for="filter-brand" class="form-label">Marque</label>
                <select id="filter-brand" name="brand" class="form-control">
                  <option value="">Toutes</option>
                  @foreach ($brands as $brand)
                    <option value="{{ $brand->name }}" {{ request('brand') === $brand->name ? 'selected' : '' }}>
                      {{ $brand->name }}
                    </option>
                  @endforeach
                </select>
              </div>
            </div>
          </details>

          <details class="filter-group" open>
            <summary>
              Technique &amp; Budget
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 12 15 18 9"/></svg>
            </summary>
            <div class="filter-group-fields">
              <div class="form-group">
                <label for="filter-fuel" class="form-label">Carburant</label>
                <select id="filter-fuel" name="fuel_type" class="form-control">
                  <option value="">Tous</option>
                  <option value="petrol" {{ request('fuel_type') === 'petrol' ? 'selected' : '' }}>Essence</option>
                  <option value="diesel" {{ request('fuel_type') === 'diesel' ? 'selected' : '' }}>Diesel</option>
                  <option value="hybrid" {{ request('fuel_type') === 'hybrid' ? 'selected' : '' }}>Hybride</option>
                  <option value="electric" {{ request('fuel_type') === 'electric' ? 'selected' : '' }}>Électrique</option>
                </select>
              </div>

              <div class="form-group">
                <label for="filter-transmission" class="form-label">Boîte de vitesses</label>
                <select id="filter-transmission" name="transmission" class="form-control">
                  <option value="">Toutes</option>
                  <option value="manual" {{ request('transmission') === 'manual' ? 'selected' : '' }}>Manuelle</option>
                  <option value="automatic" {{ request('transmission') === 'automatic' ? 'selected' : '' }}>Automatique</option>
                </select>
              </div>

              <div class="form-group">
                <label for="filter-max-price" class="form-label">Prix max / jour (DH)</label>
                <input type="number" id="filter-max-price" name="max_price" value="{{ request('max_price') }}" class="form-control" placeholder="Ex : 600" min="100" step="50">
              </div>
            </div>
          </details>

          <button type="submit" class="btn btn-primary btn-block">Appliquer les filtres</button>
        </form>
      </aside>

      <section aria-label="Liste des véhicules">
        <div class="catalogue-controls">
          <div class="cat-pills" role="group" aria-label="Filtrage rapide par catégorie">
            <a href="{{ route('catalogue') }}" class="cat-pill {{ !request('category') ? 'active' : '' }}">Tous</a>
            @foreach ($categories as $category)
              <a href="{{ route('catalogue', ['category' => $category->slug]) }}" class="cat-pill {{ request('category') === $category->slug ? 'active' : '' }}">
                {{ $category->name }}
              </a>
            @endforeach
          </div>

          <div class="catalogue-toolbar">
            <p class="results-count"><strong>{{ $vehicles->count() }}</strong> véhicule(s) trouvé(s)</p>
          </div>
        </div>

        <div class="vehicles-grid">
          @forelse ($vehicles as $vehicle)
            <article class="vehicle-card">
              <div class="vehicle-thumb">
                <div class="vehicle-thumb-actions">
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
                  @if ($vehicle->status === 'available')
                    <span class="badge badge-success badge-dot">{{ $vehicleStatusLabel }}</span>
                  @else
                    <span class="badge badge-info badge-dot">{{ $vehicleStatusLabel }}</span>
                  @endif
                </div>
                @if ($vehicle->image_url)
                  <img src="{{ asset($vehicle->image_url) }}" alt="{{ $vehicle->brand?->name }} {{ $vehicle->model }}" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                @else
                  <div class="vehicle-thumb-placeholder">
                    <svg width="78" height="78" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/></svg>
                    <span>{{ $vehicle->model }}</span>
                  </div>
                @endif
              </div>

              <div class="vehicle-body">
                <h3 class="vehicle-title">{{ $vehicle->brand?->name }} {{ $vehicle->model }}</h3>
                <p class="vehicle-brand">
                  {{ $vehicle->category?->name }} • {{ $vehicle->year }}
                  @if ($vehicle->agency)
                    • {{ $vehicle->agency->city }}
                  @endif
                </p>
                <div class="vehicle-specs">
                  <span class="spec-item">{{ $fuelLabel }}</span>
                  <span class="spec-item">{{ $transLabel }}</span>
                  <span class="spec-item">{{ $vehicle->seats_count }} places</span>
                  <span class="spec-item">{{ number_format($vehicle->mileage, 0, ',', ' ') }} km</span>
                </div>
                <div class="vehicle-footer">
                  <div class="vehicle-price">
                    <span class="price-amount">{{ number_format($vehicle->daily_price, 0, ',', ' ') }} DH</span>
                    <span class="price-period">par jour</span>
                  </div>
                  <a href="{{ route('vehicles.show', $vehicle->id) }}" class="btn btn-primary btn-sm">Détails &amp; Réserver</a>
                </div>
              </div>
            </article>
          @empty
            <p>Aucun véhicule ne correspond à vos filtres.</p>
          @endforelse
        </div>
      </section>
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
