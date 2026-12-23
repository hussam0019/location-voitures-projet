<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscription client — AutoLoc</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <script src="{{ asset('js/main.js') }}?v={{ filemtime(public_path('js/main.js')) }}" defer></script>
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
        </nav>

        <div class="nav-actions">
          <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Connexion</a>
        </div>
      </div>
    </div>
  </header>

  <main class="auth-wrapper">
    <section class="auth-card auth-card-wide" aria-label="Formulaire d'inscription">
      <div class="auth-header">
        <div class="auth-icon-badge" aria-hidden="true">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
        </div>
        <h1>Créer un compte client</h1>
        <p>Inscrivez-vous en tant que client pour réserver des véhicules en quelques clics.</p>
      </div>

      @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
      @endif

      <form action="{{ route('register') }}" method="POST" class="auth-form">
        @csrf
        <div class="form-group">
          <label for="reg-name" class="form-label">Nom complet</label>
          <div class="input-icon-wrap">
            <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <input type="text" id="reg-name" name="name" value="{{ old('name') }}" class="form-control" placeholder="Ex : Amine El Mansouri" required autocomplete="name">
          </div>
        </div>

        <div class="form-group">
          <label for="reg-email" class="form-label">Adresse email</label>
          <div class="input-icon-wrap">
            <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            <input type="email" id="reg-email" name="email" value="{{ old('email') }}" class="form-control" placeholder="exemple@email.com" required autocomplete="email">
          </div>
        </div>

        <div class="form-row-2">
          <div class="form-group">
            <label for="reg-phone" class="form-label">Téléphone</label>
            <div class="input-icon-wrap">
              <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
              <input type="tel" id="reg-phone" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="0600000000" pattern="[0-9]{10}" minlength="10" maxlength="10" inputmode="numeric" title="Le numéro doit contenir exactement 10 chiffres." required autocomplete="tel">
            </div>
          </div>

          <div class="form-group">
            <label for="reg-license" class="form-label">N° Permis de conduire</label>
            <div class="input-icon-wrap">
              <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
              <input type="text" id="reg-license" name="driving_license_number" value="{{ old('driving_license_number') }}" class="form-control" placeholder="Ex : 12/345678" required>
            </div>
          </div>
        </div>

        <div class="form-row-2">
          <div class="form-group">
            <label for="reg-password" class="form-label">Mot de passe</label>
            <div class="input-icon-wrap">
              <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
              <input type="password" id="reg-password" name="password" class="form-control" placeholder="8 caractères min." minlength="8" required autocomplete="new-password">
            </div>
          </div>

          <div class="form-group">
            <label for="reg-password-confirm" class="form-label">Confirmer</label>
            <div class="input-icon-wrap">
              <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
              <input type="password" id="reg-password-confirm" name="password_confirmation" class="form-control" placeholder="••••••••" minlength="8" required autocomplete="new-password">
            </div>
          </div>
        </div>

        <label class="form-check">
          <input type="checkbox" name="terms" required>
          J'accepte les conditions générales de location.
        </label>

        <button type="submit" class="btn btn-primary btn-block btn-lg">
          Créer mon compte
          <svg class="icon-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </button>
      </form>

      <div class="auth-footer">
        Déjà inscrit ? <a href="{{ route('login') }}">Se connecter</a>
      </div>
    </section>
  </main>

  <footer class="footer footer-compact">
    <div class="container">
      <div class="footer-bottom">
        <span>&copy; 2026 AutoLoc — Tous droits réservés.</span>
        <span>Données chiffrées et protégées</span>
      </div>
    </div>
  </footer>
</body>
</html>
