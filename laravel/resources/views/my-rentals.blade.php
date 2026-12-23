<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mes locations — AutoLoc</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('css/catalogue.css') }}">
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
          <a href="{{ route('rentals.index') }}" class="active">Mes locations</a>
          <a href="{{ route('owner.dashboard') }}">Mes voitures</a>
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
      <h1>Mes locations</h1>
      <p>Retrouvez toutes vos réservations passées, en cours et en attente de confirmation.</p>
    </div>
  </section>

  <main class="container" style="padding: 2rem 0 3rem;">
    @forelse ($rentals as $rental)
      <article class="card" style="margin-bottom: 1rem;">
        <div class="card-body">
          <div class="details-header-row">
            <div>
              <h3>{{ $rental->vehicle?->brand?->name }} {{ $rental->vehicle?->model }}</h3>
              <p class="vehicle-brand">
                Réf : <strong>{{ $rental->reference }}</strong> •
                Du {{ $rental->start_date->format('d/m/Y') }} au {{ $rental->end_date->format('d/m/Y') }}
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

          @if ($rental->options->count())
            <p style="margin-top: 0.75rem;">
              <strong>Options :</strong>
              {{ $rental->options->pluck('name')->join(', ') }}
            </p>
          @endif

          <div style="margin-top: 0.75rem; display: flex; justify-content: space-between; align-items: center;">
            <span><strong>Total :</strong> {{ number_format($rental->total_price, 0, ',', ' ') }} DH (caution : {{ number_format($rental->deposit_amount, 0, ',', ' ') }} DH)</span>
            @if ($rental->vehicle)
              <a href="{{ route('vehicles.show', $rental->vehicle->id) }}" class="btn btn-outline btn-sm">Voir le véhicule</a>
            @endif
          </div>
        </div>
      </article>
    @empty
      <div class="card">
        <div class="card-body">
          <p>Vous n'avez encore aucune location. <a href="{{ route('catalogue') }}">Parcourir le catalogue</a></p>
        </div>
      </div>
    @endforelse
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
