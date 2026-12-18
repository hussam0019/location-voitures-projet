<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AutoLoc — Location de voitures entre particuliers</title>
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

      <input type="checkbox" id="nav-toggle-check" class="nav-toggle-check" aria-hidden="true">
      <label for="nav-toggle-check" class="nav-toggle" id="nav-toggle" aria-label="Ouvrir le menu">
        <span class="nav-toggle-bar"></span>
        <span class="nav-toggle-bar"></span>
        <span class="nav-toggle-bar"></span>
      </label>

      <div class="nav-menu">
        <nav class="nav-links" aria-label="Navigation principale">
          <a href="{{ route('home') }}" class="active">Accueil</a>
          <a href="{{ route('catalogue') }}">Catalogue</a>
          @auth
            <a href="{{ route('rentals.index') }}">Mes locations</a>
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

  <main>
    <section class="hero">
      <div class="container hero-grid">
        <div class="hero-content">
          <span class="hero-badge">
            <span class="hero-badge-dot" aria-hidden="true"></span>
            Location entre particuliers • Marrakech, Casablanca &amp; Rabat
          </span>
          <h1>Louez une voiture ou <span class="text-gradient">rentabilisez la vôtre</span></h1>
          <p class="hero-lead">Réservez des véhicules vérifiés auprès d'autres membres en quelques clics ou publiez vos propres voitures pour gérer vos réservations en toute simplicité.</p>

          <div class="hero-cta-group">
            <a href="{{ route('catalogue') }}" class="btn btn-primary btn-lg">
              Explorer le catalogue
              <svg class="icon-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
            @guest
              <a href="{{ route('register') }}" class="btn btn-glass btn-lg">Créer un compte</a>
            @endguest
          </div>

          <div class="hero-trust-row">
            <div class="hero-stat">
              <strong>100%</strong>
              <span>Véhicules vérifiés</span>
            </div>
            <div class="hero-stat">
              <strong>250 DH</strong>
              <span>Tarif dès / jour</span>
            </div>
            <div class="hero-stat">
              <strong>4.9 / 5</strong>
              <span>Satisfaction membres</span>
            </div>
          </div>
        </div>

        <div class="hero-showcase">
          <div class="hero-card">
            <div class="hero-card-visual">
              <svg width="168" height="96" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/>
                <circle cx="7" cy="17" r="2"/>
                <circle cx="17" cy="17" r="2"/>
              </svg>
            </div>
            <div class="hero-card-meta">
              <div>
                <div class="hero-card-title">Large choix de véhicules</div>
                <div class="hero-card-sub">Économique, Berline, SUV &amp; Luxe</div>
              </div>
              <div class="hero-card-price">
                <strong>250 DH</strong>
                <span>dès / jour</span>
              </div>
            </div>
            <a href="{{ route('catalogue') }}" class="hero-floating-chip">
              <span>Voir les voitures disponibles</span>
              <span class="badge badge-success badge-dot">Disponible</span>
            </a>
          </div>
        </div>
      </div>
    </section>

    <div class="container">
      <section class="search-widget" aria-label="Recherche rapide de véhicule">
        <form action="{{ route('catalogue') }}" method="GET" class="search-widget-grid">
          <div class="form-group">
            <label for="search-category" class="form-label">Catégorie</label>
            <select id="search-category" name="category" class="form-control">
              <option value="">Toutes les catégories</option>
              <option value="economique">Économique</option>
              <option value="berline">Berline</option>
              <option value="suv">SUV</option>
              <option value="utilitaire">Utilitaire</option>
              <option value="luxe">Luxe</option>
            </select>
          </div>
          <div class="form-group">
            <label for="search-fuel" class="form-label">Carburant</label>
            <select id="search-fuel" name="fuel_type" class="form-control">
              <option value="">Tous</option>
              <option value="petrol">Essence</option>
              <option value="diesel">Diesel</option>
              <option value="hybrid">Hybride</option>
              <option value="electric">Électrique</option>
            </select>
          </div>
          <div class="form-group">
            <label for="search-price" class="form-label">Prix max / jour (DH)</label>
            <input type="number" id="search-price" name="max_price" class="form-control" placeholder="Ex : 600" min="100" step="50">
          </div>
          <button type="submit" class="btn btn-primary btn-lg">
            Rechercher
            <svg class="icon-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          </button>
        </form>
      </section>
    </div>

    <section class="section">
      <div class="container">
        <div class="section-header">
          <div>
            <span class="section-eyebrow">Flotte variée</span>
            <h2 class="section-title">Nos catégories de véhicules</h2>
            <p class="section-subtitle">Trouvez le gabarit adapté à votre trajet et à votre budget.</p>
          </div>
          <a href="{{ route('catalogue') }}" class="btn btn-outline btn-sm">Voir tout le catalogue</a>
        </div>

        <div class="categories-grid">
          <a href="{{ route('catalogue', ['category' => 'economique']) }}" class="category-card">
            <div class="category-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 17h14v-5l-2-4H7L5 12v5z"/><circle cx="7.5" cy="17.5" r="1.5"/><circle cx="16.5" cy="17.5" r="1.5"/></svg>
            </div>
            <h3>Économique</h3>
            <p>Dès 250 DH / jour</p>
          </a>
          <a href="{{ route('catalogue', ['category' => 'berline']) }}" class="category-card">
            <div class="category-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 16h18v-4l-3-5H6l-3 5v4z"/><circle cx="7" cy="16.5" r="1.5"/><circle cx="17" cy="16.5" r="1.5"/></svg>
            </div>
            <h3>Berline</h3>
            <p>Dès 420 DH / jour</p>
          </a>
          <a href="{{ route('catalogue', ['category' => 'suv']) }}" class="category-card">
            <div class="category-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="8" width="18" height="8" rx="2"/><circle cx="7.5" cy="17" r="2"/><circle cx="16.5" cy="17" r="2"/></svg>
            </div>
            <h3>SUV</h3>
            <p>Dès 550 DH / jour</p>
          </a>
          <a href="{{ route('catalogue', ['category' => 'utilitaire']) }}" class="category-card">
            <div class="category-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 16h15V6H1v10z"/><path d="M16 10h4l3 3v3h-7v-6z"/><circle cx="5.5" cy="17.5" r="1.5"/><circle cx="18.5" cy="17.5" r="1.5"/></svg>
            </div>
            <h3>Utilitaire</h3>
            <p>Dès 480 DH / jour</p>
          </a>
          <a href="{{ route('catalogue', ['category' => 'luxe']) }}" class="category-card">
            <div class="category-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
            </div>
            <h3>Luxe</h3>
            <p>Dès 950 DH / jour</p>
          </a>
        </div>
      </div>
    </section>

    <section class="section section-surface">
      <div class="container">
        <div class="section-header">
          <div>
            <span class="section-eyebrow">Comment ça marche</span>
            <h2 class="section-title">Un compte, deux possibilités</h2>
            <p class="section-subtitle">Chaque membre peut louer les voitures des autres et gérer ses propres véhicules.</p>
          </div>
        </div>
        <div class="steps-grid">
          <div class="step-card">
            <div class="step-number">1</div>
            <h3>Parcourez le catalogue</h3>
            <p>Filtrez par catégorie, marque, carburant ou budget pour trouver le véhicule idéal.</p>
          </div>
          <div class="step-card">
            <div class="step-number">2</div>
            <h3>Réservez en ligne</h3>
            <p>Choisissez vos dates et vos options (GPS, siège bébé, assurance) avec calcul en temps réel.</p>
          </div>
          <div class="step-card">
            <div class="step-number">3</div>
            <h3>Suivez vos locations</h3>
            <p>Retrouvez toutes vos réservations et leur statut depuis votre espace Mes locations.</p>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <a href="{{ route('home') }}" class="brand-logo">Auto<span>Loc</span></a>
          <p class="footer-desc">Plateforme de location de véhicules entre particuliers au Maroc.</p>
        </div>
        <div>
          <h4>Navigation</h4>
          <ul>
            <li><a href="{{ route('home') }}">Accueil</a></li>
            <li><a href="{{ route('catalogue') }}">Catalogue</a></li>
            @auth
              <li><a href="{{ route('rentals.index') }}">Mes locations</a></li>
            @endauth
          </ul>
        </div>
        <div>
          <h4>Espace membre</h4>
          <ul>
            <li><a href="{{ route('login') }}">Connexion</a></li>
            <li><a href="{{ route('register') }}">Inscription</a></li>
          </ul>
        </div>
        <div>
          <h4>Contact</h4>
          <ul>
            <li>Marrakech — Guéliz</li>
            <li>+212 5 24 00 00 00</li>
            <li>contact@autoloc.ma</li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <span>&copy; 2026 AutoLoc — Projet Location de Voitures.</span>
        <span>Laravel • MySQL</span>
      </div>
    </div>
  </footer>
</body>
</html>
