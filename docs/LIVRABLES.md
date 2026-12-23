# Livrables de migration

- Dossier : `C:\xampp\htdocs\Projet_FoodShare_Laravel`.
- Laravel 13.49.0 / PHP 8.3.30 / MySQL 8.0.19.
- 26 vues de pages, deux téléchargements, sept actions ; 36 routes avec l'alias `/`.
- 79 fonctions converties en neuf services, 13 fonctions d'infrastructure adaptées.
- 23 modèles, 35 Controllers de pages/actions et leur classe de base, trois middleware, trois policies et FoodShareRequest.
- Base principale `foodshare_laravel`, tests `foodshare_laravel_test` ; source `foodshare` jamais modifiée par la migration.
- URL : http://127.0.0.1:8090/index.php.

## Arborescence

```text
Projet_FoodShare_Laravel/
├── app/
│   ├── Http/Controllers/
│   ├── Http/Middleware/
│   ├── Http/Requests/
│   ├── Models/
│   ├── Policies/
│   ├── Services/
│   └── Support/
├── bootstrap/
├── config/
├── database/{migrations,schema,seeders}/
├── docs/{audit}/
├── public/{assets,uploads,build}/
├── resources/views/{components,visiteur,auth,donneur,beneficiaire,admin,compte}/
├── routes/{web,console}.php
├── storage/ (contenus privés non versionnés)
├── tests/
├── tools/
├── composer.json / composer.lock
├── package.json / package-lock.json
├── artisan
└── README.md
```

## Models

Alert, Allergen, AuditLog, AuthAttempt, Badge, BusinessProfile, Category, ContactMessage, Favorite, Listing, ListingAllergen, ListingPhoto, ListingView, Message, Notification, Report, Reservation, ReservationHistory, Review, SchemaMigration, User, UserBadge, VerificationHistory.

## Controllers

AProposController, AdminController, AnnonceController, AnnoncesController, BeneficiaireController, CarteController, CommandesController, CommentCaMarcheController, ConditionsController, ConfidentialiteController, ConnexionController, ContactController, Controller, DonneurController, DonneursProchesActionController, EquipeController, FavorisController, IndexController, InscriptionController, LanguageController, LogoutController, OffresController, ProfilController, ProfilDonneurController, ProofController, RechercherOffresActionController, ReportController, ReservationsDonneurController, ReserverActionController, RetraitController, SourcesController, StatistiquesController, StatusController, SyncFavorisActionController, ToggleFavoriActionController, VueActionController.

## Fonctionnalités

Pages publiques, catalogue SQL, recherche/filtres/pagination, détail/modal, chatbot/FAQ, auth/compte/rôles, profils particuliers et professionnels, photos et justificatifs, annonces, favoris et import, réservations/stock/concurrence, confirmation/retrait/code/avis, carte GPS et confidentialité, statistiques/Chart.js/PDF, contact et administration, français/anglais/arabe/RTL et thèmes. Le détail des correspondances est dans AUDIT_MIGRATION.md et FONCTIONS_PERSONNALISEES_LARAVEL.md.

## Schéma et migrations

23 tables natives et 14 vues importées ; définitions dans database/schema. La migration 2026_12_23_000000_baseline_foodshare vérifie le schéma sans reconstruire les tables métier. Les quantités, identifiants, relations, statuts et hashes sont conservés. Le rapport final de conservation vérifie l'original et la copie principale.

## Validation et limites

Consulter VALIDATION_MIGRATION.md pour les résultats mesurés, captures, écarts et exclusions. La migration utilise Laravel pour l'architecture et Eloquent pour l'identité/les autorisations, tout en gardant les SQL métier hérités sur la connexion Laravel. Elle n'est pas présentée comme une réécriture totale de toutes les requêtes en Eloquent.

Aucune publication ni opération sur GitHub main. Le lancement et les commandes exactes sont dans INSTALLATION_LARAVEL.md.

Dépôt Git local séparé : branche `migration/laravel`, sans remote, commit ni publication automatique. Voir docs/audit/validation-summary.json pour la synthèse machine et docs/VALIDATION_MIGRATION.md pour les cinq différences de rendu mesurées.

## Distribution GitHub

Les archives PHP et artefacts privés restent locaux. Le clone contient les outils autonomes de préparation du stockage et du schéma vide, ainsi que les guides BASE_MYSQL.md et INSTALLATION_LARAVEL.md. Les données de comptes et les uploads ne sont pas distribués.
