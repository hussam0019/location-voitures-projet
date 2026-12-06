# Cahier des Charges — Plateforme Web de Location de Voitures

**Projet académique**  
**Technologies cibles :** PHP 8+, Laravel, MySQL, HTML5, CSS3, JavaScript  

---

## 1. Contexte et Objectifs du Projet

### 1.1 Contexte
Dans le cadre de la formation en informatique, ce projet consiste à concevoir et développer une application web complète de gestion et de réservation pour une agence de location de voitures. L'application doit moderniser le processus de location en permettant aux clients de réserver des véhicules en ligne et à l'administrateur de piloter l'ensemble de la flotte, des réservations et des clients.

### 1.2 Objectifs principaux
- Offrir une interface utilisateur ergonomique, responsive et intuitive pour la consultation du catalogue et la réservation.
- Développer un espace d'administration sécurisé pour la gestion du parc automobile et le suivi des locations.
- Concevoir une base de données relationnelle normalisée (3FN) garantissant l'intégrité des données.
- Mettre en œuvre les bonnes pratiques d'ingénierie logicielle (architecture MVC, sécurité web, séparation des couches, validation des données).

---

## 2. Périmètre et Rôles Utilisateurs

L'application distingue trois grands profils d'utilisateurs :

1. **Visiteur (Non authentifié) :**
   - Consulter la page d'accueil et les offres promotionnelles.
   - Parcourir le catalogue des véhicules avec filtres et recherche.
   - Consulter la fiche détaillée d'un véhicule (caractéristiques, tarifs, disponibilité).
   - Créer un compte client ou se connecter.

2. **Client (Authentifié) :**
   - Modifier son profil et ses informations personnelles (coordonnées, permis de conduire).
   - Réserver un véhicule disponible pour une plage de dates sélectionnée.
   - Calculer automatiquement le coût total de la location (durée, options, caution).
   - Consulter l'historique et le statut de ses réservations (En attente, Confirmée, En cours, Terminée, Annulée).
   - Télécharger un récapitulatif / facture au format PDF.
   - Laisser un avis et une note après la restitution d'un véhicule.

3. **Administrateur / Gestionnaire :**
   - Accéder à un tableau de bord (statistiques : chiffre d'affaires, nombre de réservations, taux d'occupation des véhicules).
   - Gérer le parc automobile (CRUD : Ajouter, modifier, supprimer, archiver des véhicules).
   - Gérer les catégories (Économique, Berline, SUV, Utilitaire, Luxe) et les marques.
   - Valider, modifier ou annuler des réservations.
   - Gérer les utilisateurs (activation/désactivation de comptes clients).
   - Suivre l'état des véhicules (Disponible, Loué, En maintenance).

---

## 3. Spécifications Fonctionnelles Détaillées

### 3.1 Module Authentification & Sécurité
- Inscription avec validation des champs requis (nom, prénom, email unique, mot de passe sécurisé, numéro de téléphone, numéro de permis).
- Connexion / Déconnexion avec gestion de sessions sécurisées.
- Réinitialisation de mot de passe par email.
- Contrôle d'accès basé sur les rôles (Middleware Laravel : `auth`, `admin`).

### 3.2 Module Catalogue & Recherche
- Moteur de recherche multicritère :
  - Par dates de début et de fin (vérification automatique de la disponibilité).
  - Par catégorie de véhicule (SUV, Citadine, etc.).
  - Par marque et modèle.
  - Par type de carburant (Essence, Diesel, Électrique, Hybride) et type de transmission (Manuelle, Automatique).
  - Par tranche de prix journalier.
- Affichage en grille ou en liste avec pagination.

### 3.3 Module Réservation
- Sélection de dates avec vérification instantanée des conflits de réservation.
- Ajout d'options facultatives (siège bébé, GPS, conducteur additionnel, assurance tous risques).
- Calcul dynamique du montant total via JavaScript avant soumission.
- Confirmation de réservation avec enregistrement dans la base de données.
- Simulation de paiement (carte bancaire fictive ou intégration sandbox Stripe).

### 3.4 Module Administration (Back-Office)
- Dashboard avec indicateurs clés (KPIs) :
  - Nombre total de réservations du mois.
  - Revenus générés.
  - Véhicules actuellement loués vs disponibles.
- Calendrier interactif des disponibilités et réservations.
- Gestion des alertes d'entretien / révision des véhicules.

---

## 4. Spécifications Non-Fonctionnelles & Sécurité

### 4.1 Sécurité
- Protection contre les failles courantes :
  - CSRF (Cross-Site Request Forgery) sur tous les formulaires via les tokens Blade.
  - XSS (Cross-Site Scripting) via l'échappement natif du moteur de template Blade.
  - Injections SQL via l'utilisation stricte de l'ORM Eloquent et des requêtes préparées (PDO).
- Hachage fort des mots de passe (`bcrypt` / `Argon2id`).
- Validation stricte des données côté client (HTML5/JS) et côté serveur (Laravel Form Requests).

### 4.2 Ergonomie et Performance
- Design 100% Responsive adapté aux mobiles, tablettes et ordinateurs de bureau.
- Temps de chargement optimal (optimisation des requêtes SQL `with()` pour éviter le problème N+1).
- Messages de feedback clairs (alertes de succès, d'erreur, modales de confirmation).

---

## 5. Architecture Technique

### 5.1 Pile Technologique (Tech Stack)
| Composant | Technologie | Rôle |
|---|---|---|
| **Backend** | PHP 8.2+ / Laravel 11 (ou 10) | Routage, logique métier, contrôleurs, ORM Eloquent, middlewares |
| **Frontend** | HTML5, CSS3, JavaScript (ES6) | Structure des pages, stylisation et dynamisme UI |
| **Framework CSS (recommandé)** | Bootstrap 5 ou Tailwind CSS | Maquettage rapide et composants UI responsives |
| **Base de Données** | MySQL 8.0+ / MariaDB | Stockage relationnel persistant |
| **Serveur Local** | XAMPP, Laragon ou Docker | Environnement d'exécution local |
| **Gestionnaire de dépendances** | Composer (PHP), NPM (Assets / Vite) | Dépendances backend et frontend |

### 5.2 Structure du Modèle de Données (MCD Préliminaire)

#### Entités principales et attributs :
1. **users**
   - `id` (PK), `name`, `email` (Unique), `password`, `phone`, `driving_license_number`, `role` (enum: 'client', 'admin'), `created_at`, `updated_at`

2. **categories**
   - `id` (PK), `name` (ex: SUV, Berline), `description`, `slug`

3. **brands**
   - `id` (PK), `name` (ex: Renault, Peugeot, Toyota), `logo`

4. **vehicles**
   - `id` (PK), `brand_id` (FK), `category_id` (FK), `model`, `registration_plate` (Immatriculation, Unique), `year`, `daily_price`, `fuel_type`, `transmission`, `seats_count`, `mileage`, `status` (enum: 'available', 'rented', 'maintenance'), `image_url`

5. **rentals / bookings**
   - `id` (PK), `user_id` (FK), `vehicle_id` (FK), `start_date`, `end_date`, `total_price`, `deposit_amount` (Caution), `status` (enum: 'pending', 'confirmed', 'active', 'completed', 'cancelled'), `created_at`

6. **payments**
   - `id` (PK), `rental_id` (FK), `amount`, `payment_method`, `payment_status` (enum: 'pending', 'paid', 'refunded'), `transaction_id`, `paid_at`

7. **reviews**
   - `id` (PK), `user_id` (FK), `vehicle_id` (FK), `rating` (1 à 5), `comment`, `created_at`

---

## 6. Planning Prévisionnel & Étapes de Réalisation

```mermaid
flowchart TD
    A["1. Cadrage & Conception\n(Cahier des charges, MCD/MLD, Maquettes)"] --> B["2. Configuration & Modélisation\n(Setup Laravel, Migrations, Seeders)"]
    B --> C["3. Authentification & Espace Public\n(Blade, CSS, Catalogue, Filtres)"]
    C --> D["4. Moteur de Réservation\n(Logique dates, JavaScript calcul prix, CRUD résas)"]
    D --> E["5. Back-Office Administrateur\n(Gestion véhicules, validation, dashboard)"]
    E --> F["6. Tests, Sécurisation & Soutenance\n(Recette, README, Démonstration)"]
```

---

## 7. Livrables Attendus pour le Projet Scolaire
1. **Dossier de conception :** Cahier des charges, Dictionnaire de données, Schéma MCD/MLD.
2. **Code source :** Dépôt Git structuré avec commits réguliers et fichier `README.md` détaillant les étapes d'installation (`composer install`, `php artisan migrate --seed`, `npm run dev`).
3. **Base de données :** Fichier SQL d'export et migrations Laravel complètes avec jeu de fausses données (Seeders / Factories).
4. **Support de présentation :** Diaporama pour la soutenance orale et démonstration en direct.
