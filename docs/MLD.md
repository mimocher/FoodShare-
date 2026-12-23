# Modèle logique de données FoodShare

Structure native vérifiée : 23 tables métier, clés étrangères et 14 vues de compatibilité. Ce document est généré à partir des métadonnées du schéma, sans données utilisateurs.

La table `migrations` ajoutée par Laravel suit la baseline ; elle ne remplace pas la table historique `schema_migrations`.

## Relations principales

```mermaid
erDiagram
    listings ||--o{ listing_allergens : "listing_id"
    allergens ||--o{ listing_allergens : "allergen_id"
    listings ||--o{ listing_photos : "listing_id"
    reservations ||--o{ messages : "reservation_id"
    users ||--o{ messages : "sender_id"
    listings |o--o{ favorites : "listing_id"
    users |o--o{ favorites : "donor_id"
    users ||--o{ favorites : "user_id"
    users ||--o{ alerts : "user_id"
    users ||--o{ reports : "auteur_id"
    users ||--o{ user_badges : "user_id"
    badges ||--o{ user_badges : "badge_id"
    users ||--o{ business_profiles : "user_id"
    categories ||--o{ listings : "category_id"
    users ||--o{ listings : "donor_id"
    users ||--o{ reservations : "beneficiary_id"
    listings ||--o{ reservations : "listing_id"
    reservations ||--o{ reservation_history : "reservation_id"
    users |o--o{ reservation_history : "actor_id"
    users ||--o{ reviews : "auteur_id"
    users ||--o{ reviews : "cible_id"
    reservations ||--o{ reviews : "reservation_id"
    users ||--o{ notifications : "user_id"
    users |o--o{ contact_messages : "user_id"
    listings ||--o{ listing_views : "listing_id"
    users ||--o{ verification_history : "donor_id"
    users ||--o{ verification_history : "admin_id"
```

Les cardinalités représentent la nullabilité des clés étrangères. Les contraintes uniques et la clé composite du pivot sont détaillées dans le DDL de référence.

## `alerts`

| Colonne | Type MySQL | NULL | Clé / référence |
|---|---|---|---|
| `id` | `int` | NO | PK |
| `user_id` | `int` | NO | users.id |
| `mot_cle` | `varchar(100)` | YES |  |
| `category_id` | `int` | YES |  |
| `rayon_km` | `int` | YES |  |
| `active` | `tinyint(1)` | YES |  |

## `allergens`

| Colonne | Type MySQL | NULL | Clé / référence |
|---|---|---|---|
| `id` | `int` | NO | PK |
| `nom` | `varchar(100)` | NO | UNIQUE |
| `icone` | `varchar(50)` | YES |  |

## `audit_logs`

| Colonne | Type MySQL | NULL | Clé / référence |
|---|---|---|---|
| `id` | `int` | NO | PK |
| `user_id` | `int` | YES |  |
| `action` | `varchar(100)` | NO |  |
| `ip` | `varchar(45)` | NO |  |
| `details` | `text` | YES |  |
| `date` | `datetime` | YES |  |

## `auth_attempts`

| Colonne | Type MySQL | NULL | Clé / référence |
|---|---|---|---|
| `attempt_key` | `char(64)` | NO | PK |
| `failures` | `int` | NO |  |
| `window_start` | `datetime` | NO |  |

## `badges`

| Colonne | Type MySQL | NULL | Clé / référence |
|---|---|---|---|
| `id` | `int` | NO | PK |
| `nom` | `varchar(100)` | NO |  |
| `icone` | `varchar(100)` | NO |  |
| `critere` | `varchar(255)` | NO |  |
| `palier` | `enum('bronze','argent','or')` | YES |  |

## `business_profiles`

| Colonne | Type MySQL | NULL | Clé / référence |
|---|---|---|---|
| `id` | `int` | NO | PK |
| `user_id` | `int` | NO | UNIQUE, users.id |
| `nom_commerce` | `varchar(150)` | NO |  |
| `type_commerce` | `varchar(40)` | NO |  |
| `siret` | `varchar(100)` | NO |  |
| `justificatif_path` | `varchar(255)` | YES |  |
| `statut_validation` | `enum('en_attente','valide','rejete')` | NO |  |
| `date_soumission` | `datetime` | YES |  |
| `date_validation` | `datetime` | YES |  |
| `description` | `text` | YES |  |
| `photo` | `varchar(255)` | YES |  |
| `ville` | `varchar(100)` | YES |  |
| `adresse` | `varchar(255)` | YES |  |
| `telephone` | `varchar(30)` | YES |  |
| `latitude` | `decimal(10,8)` | YES |  |
| `longitude` | `decimal(11,8)` | YES |  |
| `motif` | `text` | YES |  |

## `categories`

| Colonne | Type MySQL | NULL | Clé / référence |
|---|---|---|---|
| `id` | `int` | NO | PK |
| `nom` | `varchar(100)` | NO |  |
| `slug` | `varchar(100)` | NO | UNIQUE |
| `icone` | `varchar(100)` | NO |  |
| `couleur` | `varchar(30)` | YES |  |
| `description` | `text` | YES |  |

## `contact_messages`

| Colonne | Type MySQL | NULL | Clé / référence |
|---|---|---|---|
| `id` | `int` | NO | PK |
| `user_id` | `int` | YES | users.id |
| `nom` | `varchar(201)` | NO |  |
| `email` | `varchar(190)` | NO |  |
| `sujet` | `varchar(160)` | NO |  |
| `categorie` | `varchar(30)` | NO |  |
| `message` | `text` | NO |  |
| `mail_status` | `enum('pending','sent','failed','not_configured')` | NO |  |
| `created_at` | `datetime` | NO |  |

## `favorites`

| Colonne | Type MySQL | NULL | Clé / référence |
|---|---|---|---|
| `id` | `int` | NO | PK |
| `user_id` | `int` | NO | UNIQUE, users.id |
| `listing_id` | `int` | YES | UNIQUE, listings.id |
| `donor_id` | `int` | YES | users.id |
| `date` | `datetime` | YES |  |

## `listing_allergens`

| Colonne | Type MySQL | NULL | Clé / référence |
|---|---|---|---|
| `listing_id` | `int` | NO | PK, listings.id |
| `allergen_id` | `int` | NO | PK, allergens.id |

## `listing_photos`

| Colonne | Type MySQL | NULL | Clé / référence |
|---|---|---|---|
| `id` | `int` | NO | PK |
| `listing_id` | `int` | NO | listings.id |
| `chemin` | `varchar(255)` | NO |  |
| `ordre` | `int` | YES |  |

## `listing_views`

| Colonne | Type MySQL | NULL | Clé / référence |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | PK |
| `listing_id` | `int` | NO | UNIQUE, listings.id |
| `viewer_key` | `char(64)` | NO | UNIQUE |
| `jour` | `date` | NO | UNIQUE |
| `beneficiaire` | `tinyint` | NO |  |

## `listings`

| Colonne | Type MySQL | NULL | Clé / référence |
|---|---|---|---|
| `id` | `int` | NO | PK |
| `donor_id` | `int` | NO | users.id |
| `category_id` | `int` | NO | categories.id |
| `titre` | `varchar(190)` | NO |  |
| `description` | `text` | NO |  |
| `quantite` | `decimal(8,2)` | NO |  |
| `quantite_disponible` | `decimal(8,2)` | NO |  |
| `unite` | `enum('portions','kg','pieces','paniers')` | NO |  |
| `max_reservations` | `int` | YES |  |
| `dlc` | `datetime` | NO |  |
| `retrait_debut` | `datetime` | NO |  |
| `retrait_fin` | `datetime` | NO |  |
| `adresse` | `varchar(255)` | NO |  |
| `ville` | `varchar(100)` | NO |  |
| `code_postal` | `varchar(10)` | NO |  |
| `regimes` | `json` | YES |  |
| `archived` | `tinyint(1)` | NO |  |
| `updated_at` | `datetime` | YES |  |
| `lat` | `decimal(10,8)` | YES |  |
| `lng` | `decimal(11,8)` | YES |  |
| `statut` | `enum('brouillon','publiee','reservee','retiree','expiree','annulee')` | NO |  |
| `recurrence` | `varchar(100)` | YES |  |
| `en_pause` | `tinyint(1)` | NO |  |
| `conditions_conservation` | `text` | YES |  |
| `instructions_retrait` | `text` | YES |  |
| `certifie_consommable` | `tinyint(1)` | NO |  |
| `date_creation` | `datetime` | YES |  |
| `prix` | `decimal(8,2)` | NO |  |
| `type_offre` | `varchar(40)` | NO |  |
| `image` | `varchar(255)` | NO |  |
| `date_preparation` | `date` | YES |  |
| `disponible_debut` | `datetime` | YES |  |
| `disponible_fin` | `datetime` | YES |  |
| `published_at` | `datetime` | YES |  |
| `validation_manuelle` | `tinyint` | NO |  |

## `messages`

| Colonne | Type MySQL | NULL | Clé / référence |
|---|---|---|---|
| `id` | `int` | NO | PK |
| `reservation_id` | `int` | NO | reservations.id |
| `sender_id` | `int` | NO | users.id |
| `contenu` | `text` | NO |  |
| `lu` | `tinyint(1)` | YES |  |
| `date` | `datetime` | YES |  |

## `notifications`

| Colonne | Type MySQL | NULL | Clé / référence |
|---|---|---|---|
| `id` | `int` | NO | PK |
| `user_id` | `int` | NO | users.id |
| `type` | `varchar(50)` | NO |  |
| `contenu` | `text` | NO |  |
| `lien` | `varchar(255)` | YES |  |
| `lu` | `tinyint(1)` | YES |  |
| `date` | `datetime` | YES |  |

## `reports`

| Colonne | Type MySQL | NULL | Clé / référence |
|---|---|---|---|
| `id` | `int` | NO | PK |
| `auteur_id` | `int` | NO | users.id |
| `cible_type` | `enum('listing','user','message','review')` | NO |  |
| `cible_id` | `int` | NO |  |
| `motif` | `enum('produit_perime','fraude','comportement_inapproprie','contenu_choquant','autre')` | NO |  |
| `commentaire` | `text` | YES |  |
| `photo_path` | `varchar(255)` | YES |  |
| `statut` | `enum('en_attente','traite','rejete')` | YES |  |
| `moderateur_id` | `int` | YES |  |
| `date` | `datetime` | YES |  |

## `reservation_history`

| Colonne | Type MySQL | NULL | Clé / référence |
|---|---|---|---|
| `id` | `int` | NO | PK |
| `reservation_id` | `int` | NO | reservations.id |
| `ancien_statut` | `varchar(50)` | YES |  |
| `nouveau_statut` | `varchar(50)` | NO |  |
| `commentaire` | `varchar(500)` | YES |  |
| `date` | `datetime` | YES |  |
| `actor_id` | `int` | YES | users.id |

## `reservations`

| Colonne | Type MySQL | NULL | Clé / référence |
|---|---|---|---|
| `id` | `int` | NO | PK |
| `listing_id` | `int` | NO | listings.id |
| `beneficiary_id` | `int` | NO | users.id |
| `quantite` | `decimal(8,2)` | NO |  |
| `code_retrait` | `varchar(6)` | YES | UNIQUE |
| `qr_code_path` | `varchar(255)` | YES |  |
| `creneau` | `varchar(100)` | NO |  |
| `statut` | `enum('en_attente','confirmee','retiree','annulee','absence','expiree','refusee')` | NO |  |
| `motif_annulation` | `text` | YES |  |
| `date_creation` | `datetime` | YES |  |
| `date_retrait` | `datetime` | YES |  |
| `retrait_debut` | `datetime` | YES |  |
| `retrait_fin` | `datetime` | YES |  |
| `adresse_retrait` | `varchar(255)` | YES |  |
| `instructions_retrait` | `text` | YES |  |
| `prix_unitaire` | `decimal(8,2)` | NO |  |
| `montant_total` | `decimal(10,2)` | NO |  |
| `mode_paiement` | `varchar(30)` | NO |  |
| `unite` | `varchar(20)` | NO |  |
| `cash_received_at` | `datetime` | YES |  |
| `updated_at` | `datetime` | YES |  |

## `reviews`

| Colonne | Type MySQL | NULL | Clé / référence |
|---|---|---|---|
| `id` | `int` | NO | PK |
| `reservation_id` | `int` | NO | UNIQUE, reservations.id |
| `auteur_id` | `int` | NO | UNIQUE, users.id |
| `cible_id` | `int` | NO | users.id |
| `note` | `tinyint` | NO |  |
| `commentaire` | `varchar(2000)` | YES |  |
| `qualite_produit` | `tinyint` | YES |  |
| `ponctualite` | `tinyint` | YES |  |
| `courtoisie` | `tinyint` | YES |  |
| `date` | `datetime` | YES |  |
| `conformite` | `tinyint` | YES |  |

## `schema_migrations`

| Colonne | Type MySQL | NULL | Clé / référence |
|---|---|---|---|
| `version` | `varchar(100)` | NO | PK |
| `applied_at` | `datetime` | NO |  |

## `user_badges`

| Colonne | Type MySQL | NULL | Clé / référence |
|---|---|---|---|
| `id` | `int` | NO | PK |
| `user_id` | `int` | NO | users.id |
| `badge_id` | `int` | NO | badges.id |
| `date` | `datetime` | YES |  |

## `users`

| Colonne | Type MySQL | NULL | Clé / référence |
|---|---|---|---|
| `id` | `int` | NO | PK |
| `nom` | `varchar(100)` | NO |  |
| `prenom` | `varchar(100)` | NO |  |
| `email` | `varchar(191)` | NO | UNIQUE |
| `mot_de_passe` | `varchar(255)` | NO |  |
| `role` | `enum('beneficiaire','donneur_particulier','donneur_pro','moderateur','admin')` | NO |  |
| `statut` | `enum('actif','en_attente','suspendu','banni')` | NO |  |
| `telephone` | `varchar(30)` | YES |  |
| `ville` | `varchar(100)` | NO |  |
| `adresse` | `varchar(255)` | YES |  |
| `lat` | `decimal(10,8)` | YES |  |
| `lng` | `decimal(11,8)` | YES |  |
| `rayon_action_km` | `int` | YES |  |
| `score_confiance` | `decimal(3,2)` | YES |  |
| `token_activation` | `varchar(100)` | YES |  |
| `photo` | `varchar(255)` | YES |  |
| `preferences` | `text` | YES |  |
| `allergenes_evites` | `json` | YES |  |
| `auth_version` | `int` | NO |  |
| `updated_at` | `datetime` | YES |  |
| `date_inscription` | `datetime` | YES |  |
| `date_derniere_connexion` | `datetime` | YES |  |
| `is_demo` | `tinyint` | NO |  |

## `verification_history`

| Colonne | Type MySQL | NULL | Clé / référence |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | PK |
| `donor_id` | `int` | NO | users.id |
| `admin_id` | `int` | NO | users.id |
| `decision` | `varchar(20)` | NO |  |
| `motif` | `varchar(500)` | YES |  |
| `created_at` | `datetime` | NO |  |

## Vues de compatibilité

- `fs_auth_attempts`
- `fs_commandes`
- `fs_contact_messages`
- `fs_donor_profiles`
- `fs_favoris`
- `fs_listing_allergens`
- `fs_listing_photos`
- `fs_listing_views`
- `fs_notifications`
- `fs_offres`
- `fs_reservation_history`
- `fs_reviews`
- `fs_user_profiles`
- `fs_users`

Les vues adaptent les noms de colonnes et les statuts pour les services. Les tables natives restent la source des données. Voir [BASE_MYSQL.md](BASE_MYSQL.md) pour les procédures et les droits.
