# MCD Complet et Corrigé (Choix A) — Plateforme de Location de Voitures

Ce document présente le **MCD final corrigé aligné avec le Cahier des Charges (Choix A)** : la table `reviews` conserve ses relations directes avec `USER` (`user_id`) et `VEHICLE` (`vehicle_id`), sans la contrainte d'inclusion `(I)` sur le MCD (cette vérification étant implémentée dans la logique PHP / Laravel).

---

## 1. Liste Complète des Corrections Effectuées

### A. Erreurs de modélisation Merise corrigées
1. **Suppression de la contrainte d'inclusion `(I)` entre `Rédiger` et `Effectuer` :**
   - *Problème initial :* `Rédiger` reliait `(REVIEW, USER)` et `Effectuer` reliait `(RENTAL, USER)`. L'entité `VEHICLE` n'apparaissant pas dans ces deux associations, la contrainte `(I)` était invalide en Merise et ne prouvait pas que l'utilisateur avait loué *ce véhicule précis*.
   - *Correction (Choix A) :* On conserve **`USER (0,n) — Rédiger — (1,1) REVIEW`** et **`VEHICLE (0,n) — Recevoir — (1,1) REVIEW`** (conformément à la section 5.2 du Cahier des Charges), tout en **supprimant la flèche `(I)`** du MCD. La règle *"un client ne peut noter que s'il a une location terminée (`completed`) pour ce véhicule"* est vérifiée côté serveur en PHP / Laravel.
2. **Normalisation des noms d'entités au singulier (convention Merise MCD) :**
   - Passage des noms d'entités au singulier : **`CATEGORY`**, **`BRAND`**, **`VEHICLE`**, **`RENTAL`**, **`PAYMENT`**, **`REVIEW`**, **`USER`**, **`AGENCY`**, **`OPTION`**, **`MAINTENANCE`** (les noms pluriels s'appliquent ensuite aux tables SQL / Laravel).
3. **Correction des noms d'associations :**
   - `Proposer` (entre `BRAND` et `VEHICLE`) remplacé par **`Fabriquer`**.
   - Accents ajoutés sur **`Donner lieu à`** et **`Rédiger`**.
4. **Clarification des clés primaires vs index uniques :**
   - Dans Looping, `email` (`USER`) et `registration_plate` (`VEHICLE`) doivent être marqués comme **Index Unique (`UNIQUE`)** et non comme clé primaire composée. Seul `id` est clé primaire.

### B. Entités ajoutées (Cahier des Charges & besoins métier)
5. **`AGENCY` (Multi-agences / Multi-administrateurs) :**
   - Permet à chaque administrateur de gérer sa propre flotte et de louer en tant que client les véhicules d'un autre administrateur.
   - *(Si vous choisissez le mode mono-agence, omettez simplement `AGENCY`, `Gérer` et `Détenir`.)*
6. **`OPTION` + association porteuse `Inclure` (`0,n` — `0,n`) :**
   - Gère les options de location (GPS, siège bébé, conducteur additionnel, assurance) avec `quantity` et `unit_price` figés au moment de la réservation.
7. **`MAINTENANCE` :**
   - Assure le suivi des entretiens, révisions et alertes de maintenance des véhicules.

### C. Attributs manquants & incohérences techniques corrigés
8. **Cohérence des timestamps (`created_at`, `updated_at`) :**
   - Retirés du MCD pur pour éviter les incohérences entre entités et ajoutés uniformément au MLD / migrations Laravel.
9. **Attributs ajoutés dans les entités existantes :**
   - **`USER`** : ajout de **`is_active`** (activation/désactivation d'un compte client).
   - **`VEHICLE`** : ajout de **`color`** et **`description`** ; `registration_plate` en `UNIQUE`.
   - **`CATEGORY`** & **`BRAND`** : `name` (et `slug` pour `CATEGORY`) en `UNIQUE`.
   - **`RENTAL`** : ajout de **`reference`**, **`pickup_mileage`**, **`return_mileage`**, **`actual_return_date`**.
   - **`PAYMENT`** : ajout de **`payment_type`** (`rental`, `deposit`, `refund`, `penalty`) ; `transaction_id` en `UNIQUE` nullable.
   - **`REVIEW`** : ajout de **`is_approved`** (modération éventuelle par l'admin).

---

## 2. Diagramme MCD Corrigé Complet (Choix A)

```mermaid
flowchart TB
    CATEGORY["CATEGORY"] ---|"0,n"| REGROUPER(["Regrouper"]) ---|"1,1"| VEHICLE["VEHICLE"]
    BRAND["BRAND"] ---|"0,n"| FABRIQUER(["Fabriquer"]) ---|"1,1"| VEHICLE
    AGENCY["AGENCY"] ---|"0,n"| DETENIR(["Détenir"]) ---|"1,1"| VEHICLE
    USER["USER"] ---|"0,n"| GERER(["Gérer"]) ---|"1,1"| AGENCY
    VEHICLE ---|"0,n"| SUBIR(["Subir"]) ---|"1,1"| MAINTENANCE["MAINTENANCE"]
    VEHICLE ---|"0,n"| RECEVOIR(["Recevoir"]) ---|"1,1"| REVIEW["REVIEW"]
    USER ---|"0,n"| REDIGER(["Rédiger"]) ---|"1,1"| REVIEW
    VEHICLE ---|"0,n"| CONCERNER(["Concerner"]) ---|"1,1"| RENTAL["RENTAL"]
    USER ---|"0,n"| EFFECTUER(["Effectuer"]) ---|"1,1"| RENTAL
    RENTAL ---|"0,n"| INCLURE(["Inclure"]) ---|"0,n"| OPTION["OPTION"]
    RENTAL ---|"0,n"| DONNER(["Donner lieu à"]) ---|"1,1"| PAYMENT["PAYMENT"]
```

---

## 3. Dictionnaire Complet des Entités et Attributs

### `USER`
| Attribut | Type SQL cible | Contraintes | Description |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | **PK**, Auto-increment | Identifiant unique |
| `name` | VARCHAR(150) | NOT NULL | Nom complet |
| `email` | VARCHAR(255) | NOT NULL, **UNIQUE** | Adresse email |
| `password` | VARCHAR(255) | NOT NULL | Mot de passe haché |
| `phone` | VARCHAR(30) | NULLABLE | Numéro de téléphone |
| `driving_license_number` | VARCHAR(50) | NULLABLE | Numéro de permis (requis pour louer) |
| `role` | ENUM(`client`, `admin`) | NOT NULL, DEFAULT `client` | Rôle applicatif |
| `is_active` | BOOLEAN | NOT NULL, DEFAULT `true` | Activation / suspension du compte |

### `AGENCY` *(Optionnel : uniquement si mode Multi-agences)*
| Attribut | Type SQL cible | Contraintes | Description |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | **PK**, Auto-increment | Identifiant unique |
| `name` | VARCHAR(150) | NOT NULL | Nom de l'agence |
| `address` | VARCHAR(255) | NOT NULL | Adresse postale |
| `city` | VARCHAR(100) | NOT NULL | Ville |
| `phone` | VARCHAR(30) | NOT NULL | Téléphone de l'agence |
| `email` | VARCHAR(255) | NULLABLE | Email de contact |

### `CATEGORY`
| Attribut | Type SQL cible | Contraintes | Description |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | **PK**, Auto-increment | Identifiant unique |
| `name` | VARCHAR(100) | NOT NULL, **UNIQUE** | Nom (ex: SUV, Berline) |
| `slug` | VARCHAR(120) | NOT NULL, **UNIQUE** | Identifiant URL |
| `description` | TEXT | NULLABLE | Description de la catégorie |

### `BRAND`
| Attribut | Type SQL cible | Contraintes | Description |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | **PK**, Auto-increment | Identifiant unique |
| `name` | VARCHAR(100) | NOT NULL, **UNIQUE** | Nom de la marque (ex: Renault) |
| `logo` | VARCHAR(255) | NULLABLE | Chemin ou URL du logo |

### `VEHICLE`
| Attribut | Type SQL cible | Contraintes | Description |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | **PK**, Auto-increment | Identifiant unique |
| `model` | VARCHAR(100) | NOT NULL | Modèle (ex: Clio V) |
| `registration_plate` | VARCHAR(30) | NOT NULL, **UNIQUE** | Plaque d'immatriculation |
| `year` | SMALLINT UNSIGNED | NOT NULL | Année de mise en circulation |
| `color` | VARCHAR(50) | NULLABLE | Couleur du véhicule |
| `daily_price` | DECIMAL(10,2) | NOT NULL | Tarif journalier |
| `fuel_type` | ENUM(`petrol`, `diesel`, `electric`, `hybrid`) | NOT NULL | Type de carburant |
| `transmission` | ENUM(`manual`, `automatic`) | NOT NULL | Boîte de vitesses |
| `seats_count` | TINYINT UNSIGNED | NOT NULL | Nombre de places |
| `mileage` | INT UNSIGNED | NOT NULL, DEFAULT 0 | Kilométrage actuel |
| `status` | ENUM(`available`, `rented`, `maintenance`) | NOT NULL, DEFAULT `available` | Disponibilité physique |
| `description` | TEXT | NULLABLE | Détails et équipements |
| `image_url` | VARCHAR(255) | NULLABLE | Photo principale |

### `MAINTENANCE`
| Attribut | Type SQL cible | Contraintes | Description |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | **PK**, Auto-increment | Identifiant unique |
| `type` | VARCHAR(100) | NOT NULL | Type (Vidange, Pneus, Contrôle technique) |
| `description` | TEXT | NULLABLE | Détails de l'intervention |
| `cost` | DECIMAL(10,2) | NULLABLE | Coût de la maintenance |
| `start_date` | DATE | NOT NULL | Date de début |
| `end_date` | DATE | NULLABLE | Date de fin prévue / réelle |
| `mileage_at_service` | INT UNSIGNED | NULLABLE | Kilométrage lors de l'entretien |
| `status` | ENUM(`scheduled`, `in_progress`, `completed`) | NOT NULL, DEFAULT `scheduled` | État de l'entretien |

### `RENTAL`
| Attribut | Type SQL cible | Contraintes | Description |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | **PK**, Auto-increment | Identifiant unique |
| `reference` | VARCHAR(40) | NOT NULL, **UNIQUE** | Référence dossier/facture |
| `start_date` | DATETIME | NOT NULL | Date/heure de début |
| `end_date` | DATETIME | NOT NULL | Date/heure de fin prévue |
| `actual_return_date` | DATETIME | NULLABLE | Date/heure de restitution réelle |
| `pickup_mileage` | INT UNSIGNED | NULLABLE | Kilométrage au départ |
| `return_mileage` | INT UNSIGNED | NULLABLE | Kilométrage au retour |
| `total_price` | DECIMAL(10,2) | NOT NULL | Montant total calculé |
| `deposit_amount` | DECIMAL(10,2) | NOT NULL, DEFAULT 0 | Montant de la caution |
| `status` | ENUM(`pending`, `confirmed`, `active`, `completed`, `cancelled`) | NOT NULL, DEFAULT `pending` | Cycle de vie de la location |

### `OPTION`
| Attribut | Type SQL cible | Contraintes | Description |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | **PK**, Auto-increment | Identifiant unique |
| `name` | VARCHAR(100) | NOT NULL, **UNIQUE** | Nom (GPS, Siège bébé, Assurance...) |
| `description` | TEXT | NULLABLE | Détails de l'option |
| `daily_price` | DECIMAL(10,2) | NOT NULL | Tarif journalier de l'option |

### `PAYMENT`
| Attribut | Type SQL cible | Contraintes | Description |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | **PK**, Auto-increment | Identifiant unique |
| `amount` | DECIMAL(10,2) | NOT NULL | Montant payé |
| `payment_type` | ENUM(`rental`, `deposit`, `refund`, `penalty`) | NOT NULL, DEFAULT `rental` | Nature du flux financier |
| `payment_method` | ENUM(`card`, `cash`, `transfer`, `stripe`) | NOT NULL | Moyen de paiement |
| `payment_status` | ENUM(`pending`, `paid`, `failed`, `refunded`) | NOT NULL, DEFAULT `pending` | Statut de la transaction |
| `transaction_id` | VARCHAR(150) | NULLABLE, **UNIQUE** | Référence passerelle de paiement |
| `paid_at` | DATETIME | NULLABLE | Date effective du paiement |

### `REVIEW`
| Attribut | Type SQL cible | Contraintes | Description |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | **PK**, Auto-increment | Identifiant unique |
| `rating` | TINYINT UNSIGNED | NOT NULL | Note de 1 à 5 |
| `comment` | TEXT | NULLABLE | Commentaire du client |
| `is_approved` | BOOLEAN | NOT NULL, DEFAULT `true` | Modération administrateur |

---

## 4. Associations, Cardinalités et Attributs Portés

| Association | Entité A (Cardinalité) | Entité B (Cardinalité) | Attributs portés | Signification |
|---|---|---|---|---|
| **Regrouper** | `CATEGORY` (`0,n`) | `VEHICLE` (`1,1`) | — | Une catégorie regroupe 0..n véhicules ; un véhicule a 1 catégorie. |
| **Fabriquer** | `BRAND` (`0,n`) | `VEHICLE` (`1,1`) | — | Une marque fabrique 0..n véhicules ; un véhicule a 1 marque. |
| **Gérer** *(Multi-ag.)* | `USER` (`0,n`) | `AGENCY` (`1,1`) | — | Un admin gère 0..n agences ; une agence a 1 propriétaire. |
| **Détenir** *(Multi-ag.)* | `AGENCY` (`0,n`) | `VEHICLE` (`1,1`) | — | Une agence détient 0..n véhicules ; un véhicule appartient à 1 agence. |
| **Subir** | `VEHICLE` (`0,n`) | `MAINTENANCE` (`1,1`) | — | Un véhicule subit 0..n maintenances ; une maintenance concerne 1 véhicule. |
| **Recevoir** | `VEHICLE` (`0,n`) | `REVIEW` (`1,1`) | — | Un véhicule reçoit 0..n avis ; un avis porte sur 1 véhicule. |
| **Rédiger** | `USER` (`0,n`) | `REVIEW` (`1,1`) | — | Un utilisateur rédige 0..n avis ; un avis est rédigé par 1 utilisateur. |
| **Concerner** | `VEHICLE` (`0,n`) | `RENTAL` (`1,1`) | — | Un véhicule est loué dans 0..n locations ; une location porte sur 1 véhicule. |
| **Effectuer** | `USER` (`0,n`) | `RENTAL` (`1,1`) | — | Un utilisateur effectue 0..n locations ; une location est liée à 1 client. |
| **Inclure** | `RENTAL` (`0,n`) | `OPTION` (`0,n`) | `quantity`, `unit_price` | Une location inclut 0..n options avec quantité et prix figé. |
| **Donner lieu à** | `RENTAL` (`0,n`) | `PAYMENT` (`1,1`) | — | Une location génère 0..n paiements (acompte, solde, caution, remboursement). |

---

## 5. Règles de Gestion (Contraintes Métier vérifiées en SQL & PHP/Laravel)

1. **Cohérence des dates :** `end_date > start_date` pour `RENTAL`, et `end_date >= start_date` pour `MAINTENANCE`.
2. **Absence de chevauchement :** Un véhicule ne peut pas avoir deux locations dont les intervalles `[start_date, end_date]` se chevauchent avec un statut `confirmed` ou `active` (ni chevaucher une `MAINTENANCE` en cours).
3. **Interdiction d'auto-location (Multi-agences) :** Un administrateur ne peut pas louer un véhicule appartenant à sa propre agence (`rental.user_id != rental.vehicle.agency.owner_id`).
4. **Règle d'inclusion pour les avis (remplace `(I)` dans le code PHP/Laravel) :** Avant d'enregistrer un `REVIEW`, le contrôleur/Policy Laravel vérifie que l'utilisateur connecté possède au moins une location `completed` sur ce `vehicle_id` (`Rental::where('user_id', $user->id)->where('vehicle_id', $vehicle->id)->where('status', 'completed')->exists()`), et qu'il n'a pas déjà déposé d'avis pour ce véhicule.
5. **Validité de la note :** `1 <= review.rating <= 5`.
6. **Permis obligatoire :** Un utilisateur ne peut finaliser une location que si `driving_license_number` est renseigné et `is_active == true`.

---

## 6. MLD Résultant (Tables et Clés Étrangères pour SQL / Laravel)

*(En plus des colonnes métier ci-dessous, chaque table Laravel inclut `created_at` et `updated_at` via `$table->timestamps()`).*

* **`users`** (`id`, `name`, `email`, `password`, `phone`, `driving_license_number`, `role`, `is_active`, `created_at`, `updated_at`)
* **`agencies`** *(optionnel)* (`id`, **`owner_id` $\rightarrow$ `users.id`**, `name`, `address`, `city`, `phone`, `email`, `created_at`, `updated_at`)
* **`categories`** (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`)
* **`brands`** (`id`, `name`, `logo`, `created_at`, `updated_at`)
* **`vehicles`** (`id`, **`category_id` $\rightarrow$ `categories.id`**, **`brand_id` $\rightarrow$ `brands.id`**, **`agency_id` $\rightarrow$ `agencies.id`** *(si multi-ag.)*, `model`, `registration_plate`, `year`, `color`, `daily_price`, `fuel_type`, `transmission`, `seats_count`, `mileage`, `status`, `description`, `image_url`, `created_at`, `updated_at`)
* **`maintenances`** (`id`, **`vehicle_id` $\rightarrow$ `vehicles.id`**, `type`, `description`, `cost`, `start_date`, `end_date`, `mileage_at_service`, `status`, `created_at`, `updated_at`)
* **`rentals`** (`id`, **`user_id` $\rightarrow$ `users.id`**, **`vehicle_id` $\rightarrow$ `vehicles.id`**, `reference`, `start_date`, `end_date`, `actual_return_date`, `pickup_mileage`, `return_mileage`, `total_price`, `deposit_amount`, `status`, `created_at`, `updated_at`)
* **`options`** (`id`, `name`, `description`, `daily_price`, `created_at`, `updated_at`)
* **`rental_option`** *(table pivot issue de `Inclure`)* (**`rental_id` $\rightarrow$ `rentals.id`**, **`option_id` $\rightarrow$ `options.id`**, `quantity`, `unit_price`, **PK composite (`rental_id`, `option_id`)**)
* **`payments`** (`id`, **`rental_id` $\rightarrow$ `rentals.id`**, `amount`, `payment_type`, `payment_method`, `payment_status`, `transaction_id`, `paid_at`, `created_at`, `updated_at`)
* **`reviews`** (`id`, **`user_id` $\rightarrow$ `users.id`**, **`vehicle_id` $\rightarrow$ `vehicles.id`**, `rating`, `comment`, `is_approved`, `created_at`, `updated_at`)
