# Installation et exploitation Laravel

## Prérequis Windows

PHP ≥ 8.3 (vérifié en 8.3.30), Composer 2, MySQL 8 (vérifié en 8.0.19), Git et Node.js/npm (Node 22 vérifié). Les extensions PHP nécessaires comprennent PDO/pdo_mysql, mbstring, OpenSSL, XML/DOM, fileinfo, ctype, tokenizer, curl, iconv et session. Composer précise les exigences exactes via `composer check-platform-reqs`.

XAMPP peut continuer à servir d’autres projets avec son propre PHP. Pour FoodShare Laravel, placer l’installation PHP compatible dans le PATH du terminal, par exemple :

```powershell
$env:Path = 'C:\php83;' + $env:Path
php -v
php --ini
composer --version
node -v
npm -v
```

Adapter le chemin à la machine. Ne pas remplacer les exécutables d’une installation existante.

## Première installation

Depuis un clone du dépôt :

```powershell
php tools/prepare-storage.php
composer install --no-interaction --prefer-dist
composer check-platform-reqs
npm ci
Copy-Item .env.example .env
php artisan key:generate
```

`prepare-storage.php` ne nécessite pas Composer, ne modifie pas les fichiers existants et prépare les répertoires inscriptibles. Ne pas écraser un `.env` déjà configuré ni régénérer sa clé lors d’une simple mise à jour.

Renseigner `DB_DATABASE=foodshare_laravel`, les identifiants de l’application et ceux de maintenance. Ces deux connexions ciblent la même base dédiée. L’application refuse la base originale `foodshare`. Garder `APP_DEBUG=false` hors dépannage local et `APP_URL` cohérent avec le port choisi.

## Préparer MySQL

Lire [BASE_MYSQL.md](BASE_MYSQL.md) : créer manuellement une base vide, des comptes dédiés et leurs droits. Le dépôt ne contient aucun utilisateur, secret MySQL, justificatif ou sauvegarde de données.

```powershell
# Inspection hors connexion :
php tools/initialize-database.php --dry-run
# Seulement pour cette première installation, sur une base vide :
php tools/initialize-database.php --apply-empty
php artisan migrate --database=maintenance
php artisan db:seed --database=maintenance --class=ReferenceDataSeeder
php artisan migrate:status --database=maintenance
```

L’initialisation refuse une base qui contient des tables ou vues, ainsi que les routines et événements visibles par le compte de maintenance. Utiliser une base nouvellement créée ; les droits de ce compte peuvent limiter la visibilité des autres métadonnées. Elle ne crée pas la base ni les comptes SQL. Elle crée 23 tables dans l’ordre des clés étrangères et 14 vues ciblant cette base. La migration valide le schéma importé et crée la table de suivi `migrations`. Le seeder ne remplit que les tables de catégories/allergènes entièrement vides.

Le DDL MySQL n’est pas transactionnel : après une erreur, faire examiner la base partiellement créée. L’outil ne supprime rien et refuse une réexécution sur cet état. Pour une base existante, sauvegarder puis examiner sa compatibilité ; ne pas exécuter l’initialisation ou une commande destructive.

## Ressources, stockage et serveur

```powershell
npm run build
php artisan serve --host=127.0.0.1 --port=8090
```

Ouvrir http://127.0.0.1:8090/index.php. `npm run build` contrôle 39 ressources via `docs/audit/assets.json` et écrit `public/build/foodshare-assets.json`. Le site utilise directement les CSS/JS livrés dans `public/assets`.

PHP doit pouvoir écrire dans `storage`, `bootstrap/cache` et `public/uploads/photos`. Les photos utilisateurs restent hors Git ; les justificatifs restent dans `storage/app/private/verification` et les caches PDF dans `storage/app/private/dompdf`. Aucun `storage:link` n’est nécessaire. Le téléchargement des preuves passe par `justificatif.php` et une policy administrateur.

Pour Apache, configurer PHP ≥ 8.3 et un VirtualHost dont le DocumentRoot est le dossier `public`, avec les réécritures activées. Protéger l’accès aux fichiers de configuration et utiliser HTTPS pour une mise en service publique. Le serveur Artisan ci-dessus couvre le développement local.

## Comptes

Une nouvelle installation contient seulement les références catégories/allergènes. Créer les comptes par l’interface. La promotion du premier administrateur est une opération manuelle et ciblée, décrite dans [BASE_MYSQL.md](BASE_MYSQL.md#premier-administrateur). Aucun identifiant partagé n’est publié.

Sur l’installation de migration préexistante, conserver les comptes et les données déjà copiés, sans réimporter le schéma.

## Tests isolés

Sans MySQL :

```powershell
php vendor/bin/phpunit --testsuite=Unit --do-not-cache-result
php tools/initialize-database.php --dry-run
npm run build
```

Pour les tests intégrés, créer une **autre base vide** nommée `foodshare_laravel_test` et son compte dédié. Créer localement `.env.testing` depuis le modèle, avec `APP_ENV=testing`, cette base, une clé propre et un cookie distinct ; ne pas publier ce fichier. Renseigner également les identifiants de maintenance de test.

```powershell
php tools/initialize-database.php --dry-run --database=foodshare_laravel_test
php tools/initialize-database.php --apply-empty --database=foodshare_laravel_test
php artisan migrate --database=maintenance --env=testing
php artisan db:seed --database=maintenance --class=ReferenceDataSeeder --env=testing
php artisan serve --env=testing --host=127.0.0.1 --port=8091
# Dans un deuxième terminal, créer les fixtures synthétiques :
php tests/migration-functional.php
php tests/migration-concurrency.php
# Les contrats Feature supposent notamment un admin actif et un bénéficiaire :
php artisan test
```

Les tests d’écriture refusent une autre base. Les suites fonctionnelles créent leurs comptes avec des mots de passe aléatoires et stockent leurs cookies/rapports dans `storage/app/migration`, exclu de Git. Elles ne doivent pas cibler des données réelles.

Les scripts de comparaison visuelle, PDF de référence et sessions historiques restent des outils de validation de la migration : ils nécessitent la référence PHP et des profils navigateur privés, non fournis par le dépôt. Leurs résultats historiques sont dans [VALIDATION_MIGRATION.md](VALIDATION_MIGRATION.md). Le clone public fonctionne sans ces artefacts.

## Expiration planifiée

`php artisan foodshare:expire` applique les règles d’expiration à la base Laravel configurée. La commande est déclarée toutes les cinq minutes dans `routes/console.php`. Pour l’activer, configurer explicitement le Planificateur de tâches Windows afin d’exécuter `php artisan schedule:run` chaque minute, avec ce projet comme dossier de démarrage. Aucun service ni tâche Windows n’est installé automatiquement.

## Dépannage

- PHP incompatible : vérifier le binaire utilisé par Composer et le terminal ; PHP 8.3 minimum.
- Accès MySQL refusé : vérifier serveur, port, droits et les deux comptes de `.env`.
- Schéma absent : `migrate` valide les tables importées ; il ne remplace pas l’initialisation d’une base vide.
- Mélange de collations : conserver la collation de connexion `utf8mb4_general_ci` fournie. Les tables restent en `utf8mb4_unicode_ci`.
- Session/CSRF expiré : rafraîchir le formulaire et garder les protections actives. Les cookies Laravel sont séparés de l’ancienne application.
- Vue compilée ancienne : `php artisan view:clear`.
- Catalogue vide : attendu sur une base neuve ; créer ses comptes et annonces. Ne pas modifier les dates de données reprises pour contourner l’expiration.
- Carte : les tuiles OpenStreetMap nécessitent Internet et les positions précises des particuliers restent privées.
- PDF : vérifier les extensions PHP, Composer et le droit d’écriture dans le cache privé.
