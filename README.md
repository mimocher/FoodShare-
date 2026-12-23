# FoodShare

FoodShare est une application de partage alimentaire qui met en relation les donneurs et les bénéficiaires pour réduire le gaspillage. Cette version Laravel conserve les écrans, les ressources graphiques et les parcours de l’application FoodShare.

## Fonctionnalités

| Profil | Possibilités |
|---|---|
| Visiteur | Consulter et rechercher les annonces, utiliser les favoris locaux, découvrir le projet et créer un compte. |
| Bénéficiaire | Réserver des portions, suivre ses demandes, gérer ses favoris, consulter la carte et laisser un avis après un retrait. |
| Donneur particulier ou professionnel | Gérer son profil, ses annonces et photos, les réservations, les retraits, les statistiques et les rapports PDF. |
| Administrateur | Superviser les comptes, annonces et catégories, examiner les justificatifs et valider les profils professionnels. |

Authentification et autorisations par rôle, protection CSRF, suivi des stocks et réservations concurrentes, contrôle des téléversements et des justificatifs privés. L’interface propose français, anglais et arabe, ainsi que les thèmes clair et sombre. La précision GPS des particuliers respecte les règles de confidentialité du projet.

Les dons gratuits constituent la configuration d’exemple. Les options de contributions payantes et d’envoi de contact sont désactivées par défaut.

## Technologies

Versions verrouillées et environnement vérifié lors de la migration :

| Élément | Version / utilisation |
|---|---|
| Laravel | **13.49.0** dans `composer.lock` |
| PHP | **8.3 minimum**, vérifié avec 8.3.30 |
| MySQL | Vérifié avec **8.0.19**, InnoDB, utf8mb4 ; MariaDB non validé |
| Interface | Blade, HTML, CSS et JavaScript natif |
| Cartographie | Leaflet **1.9.4**, tuiles OpenStreetMap |
| Graphiques | Chart.js **4.5.1** |
| PDF | Dompdf **3.1.6** |
| Outils | Composer 2, Node.js 22 vérifié, npm ; PHPUnit 12.5 |

Les CSS, JavaScript, images et bibliothèques du site sont livrés dans `public/assets`. Le build vérifie les empreintes de **39 ressources** et génère un manifeste ; il ne nécessite aucun serveur Vite. Les dépendances PHP et leurs versions exactes figurent dans `composer.lock`.

## Installation sous Windows / XAMPP

Installer Git, Composer 2, PHP ≥ 8.3, MySQL 8 et Node.js/npm. Si le PHP fourni par XAMPP est plus ancien, utiliser une installation PHP 8.3 séparée dans le terminal. Vérifier `php -v` et `php --ini`.

### 1. Cloner et installer

```powershell
git clone https://github.com/mehdizellal/Projet_FoodShare_Laravel.git
cd Projet_FoodShare_Laravel
php tools/prepare-storage.php
composer install
composer check-platform-reqs
npm ci
Copy-Item .env.example .env
php artisan key:generate
```

La copie de `.env` et la génération de clé concernent une première installation. Conserver la clé d’une installation existante. `npm install` est également possible ; `npm ci` utilise le verrou fourni.

### 2. Configurer et préparer MySQL

Dans `.env`, renseigner les identifiants de **sa propre installation** :

- `DB_DATABASE=foodshare_laravel` : nom dédié accepté par les protections du projet.
- `DB_USERNAME` et `DB_PASSWORD` : compte applicatif.
- `DB_MAINTENANCE_USERNAME` et `DB_MAINTENANCE_PASSWORD` : compte d’installation avec les droits DDL sur cette même base.
- `APP_URL=http://127.0.0.1:8090`.

Créer séparément une base **vide** `foodshare_laravel` et des comptes MySQL adaptés, selon le [guide MySQL](docs/BASE_MYSQL.md). Aucun ancien projet PHP ni sauvegarde privée n’est nécessaire pour une installation neuve.

Examiner le plan hors connexion, puis appliquer **uniquement à une nouvelle base vide** :

```powershell
php tools/initialize-database.php --dry-run
# Après configuration et création manuelle de la base vide :
php tools/initialize-database.php --apply-empty
php artisan migrate --database=maintenance
php artisan db:seed --database=maintenance --class=ReferenceDataSeeder
```

Le premier outil crée les **23 tables et 14 vues**, sans données utilisateurs. La migration Laravel valide ensuite cette baseline et enregistre sa version. Le seeder ajoute seulement les catégories et allergènes de référence.

**Sur une base existante, ne pas lancer l’initialisation.** Ne pas utiliser `migrate:fresh`, `db:wipe` ou un import par-dessus des données existantes. Consulter le guide pour les sauvegardes, les droits MySQL et les échecs partiels.

### 3. Vérifier les ressources et démarrer

```powershell
npm run build
php artisan serve --host=127.0.0.1 --port=8090
```

Ouvrir [FoodShare en local](http://127.0.0.1:8090/index.php). Le serveur Artisan est destiné au développement local. Le catalogue d’une installation neuve est vide : créer ses propres comptes et annonces.

Les uploads utilisateurs et justificatifs ne sont pas distribués. `tools/prepare-storage.php` prépare leurs répertoires. **`php artisan storage:link` n’est pas nécessaire** : les photos passent par `public/uploads/photos` ; les justificatifs restent dans `storage/app/private/verification` et sont servis par un contrôleur autorisé. Ne pas créer de lien public vers ces justificatifs.

Pour obtenir le premier administrateur, créer d’abord son compte par l’inscription, puis suivre la promotion explicite décrite dans le [guide MySQL](docs/BASE_MYSQL.md#premier-administrateur). Aucun compte ou mot de passe de démonstration n’est fourni.

## Tests

Contrôles sans connexion MySQL :

```powershell
php vendor/bin/phpunit --testsuite=Unit --do-not-cache-result
php tools/initialize-database.php --dry-run
npm run build
node tools/audit-publication.mjs --history
```

Les tests fonctionnels et de concurrence nécessitent une base dédiée `foodshare_laravel_test`, un `.env.testing` local et des fixtures. Ils créent des données synthétiques : lire le [guide d’installation](docs/INSTALLATION_LARAVEL.md#tests-isoles) avant de les exécuter. Les comparaisons historiques avec l’ancienne version nécessitent des artefacts locaux privés, absents de GitHub.

## Structure

```text
app/          Controllers, middleware, requests, modèles, policies, services et helpers
bootstrap/    Amorçage Laravel
config/       Configuration sans secrets
database/     Baseline, schémas, seeders et factory de test
public/       Point d’entrée et ressources CSS/JS/images
resources/    Vues Blade et composants
routes/       Routes web et commandes planifiées
storage/      Répertoires de travail ; contenus privés exclus
tests/        Contrats Laravel, tests unitaires, HTTP et navigateur
tools/        Installation, vérification des ressources et audit de publication
docs/         Architecture, fonctions, MLD, installation et résultats de validation
```

## Documentation

- [Documentation technique et audit de migration](docs/AUDIT_MIGRATION.md)
- [Fonctions personnalisées et correspondances Laravel](docs/FONCTIONS_PERSONNALISEES_LARAVEL.md)
- [Modèle logique de données — MLD](docs/MLD.md)
- [Base MySQL et installation du schéma](docs/BASE_MYSQL.md)
- [Guide d’installation et d’exploitation Laravel](docs/INSTALLATION_LARAVEL.md)
- [Rapport de validation de la migration](docs/VALIDATION_MIGRATION.md)
- [Livrables](docs/LIVRABLES.md)
- [Synthèse des résultats automatisés](docs/audit/validation-summary.json)
- [Politique de publication et exclusions](docs/PUBLICATION_GITHUB.md)

Les rapports de migration décrivent les vérifications réalisées localement. Ils ne constituent pas des données de démonstration livrées avec le dépôt.

## Mettre à jour le dépôt

Depuis ce dossier Laravel :

```powershell
git status
git add .
node tools/audit-publication.mjs --index
git diff --cached --stat
git commit -m "Description de la modification"
node tools/audit-publication.mjs --history
git pull --rebase origin main
git push origin main
```

Conserver les secrets dans les fichiers `.env` locaux. Après intégration de commits distants, refaire l’audit avant le push si leur contenu n’a pas encore été vérifié.
