# Base MySQL FoodShare

## Schéma livré

Le dépôt fournit uniquement la structure : 23 tables InnoDB, 14 vues de compatibilité `fs_*` et les catégories/allergènes de référence. Il ne contient aucune ligne d’utilisateur, réservation, message ou justificatif.

- [MLD](MLD.md) : tables, clés et relations.
- `database/schema/baseline-tables.json` : DDL vérifié des tables.
- `database/schema/baseline-views.json` : expressions SELECT des vues héritées. Le qualificatif historique `foodshare` est remplacé uniquement dans les identifiants par l’outil d’installation.
- `database/schema/foodshare.mysql.sql` : structure des tables dans l’ordre des dépendances ; les vues sont préparées par l’outil PHP.
- `docs/audit/database-schema.json` : métadonnées des colonnes, index et contraintes, sans contenu des tables.

Environnement validé : MySQL 8.0.19. Une compatibilité MariaDB n’est pas revendiquée. Les tables utilisent `utf8mb4_unicode_ci`, la connexion `utf8mb4_general_ci` pour conserver les comparaisons des expressions héritées.

## Créer une nouvelle base dédiée

Dans un client MySQL connecté comme administrateur, créer manuellement **une base absente** :

```sql
CREATE DATABASE foodshare_laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Créer ses propres comptes SQL via le gestionnaire MySQL de son choix, avec des mots de passe privés et uniques. Aucun mot de passe prédéfini n’est fourni. Configurer leur hôte selon le serveur MySQL et l’adresse de connexion.

| Compte | Portée et droits |
|---|---|
| Application | Sur `foodshare_laravel.*` uniquement : SELECT, INSERT, UPDATE, DELETE, SHOW VIEW. |
| Installation / maintenance | Sur cette même base uniquement : droits applicatifs, CREATE, ALTER, INDEX, REFERENCES, CREATE VIEW. D’éventuelles migrations futures peuvent demander des droits supplémentaires à examiner. |

Les vues neuves utilisent `SQL SECURITY INVOKER` : le compte applicatif doit aussi accéder aux tables sous-jacentes. Aucun `DEFINER` personnel n’est incorporé.

Renseigner `DB_USERNAME`/`DB_PASSWORD` et `DB_MAINTENANCE_USERNAME`/`DB_MAINTENANCE_PASSWORD` dans `.env`. Aucun compte ne doit avoir accès à une autre application pour cette installation.

## Initialiser exclusivement une base vide

```powershell
php tools/initialize-database.php --dry-run
php tools/initialize-database.php --apply-empty
php artisan migrate --database=maintenance
php artisan db:seed --database=maintenance --class=ReferenceDataSeeder
```

Le mode `--dry-run` est entièrement hors connexion, ne lit pas `.env` et n’écrit pas dans MySQL. Le mode `--apply-empty` exige que la base configurée corresponde au nom demandé et ne contienne aucune table ni vue. Les routines et événements visibles sont aussi refusés, mais leur visibilité dépend des privilèges MySQL ; créer une base neuve plutôt que présumer vide une ancienne base. Les seules cibles acceptées sont `foodshare_laravel` et `foodshare_laravel_test`.

La baseline Laravel valide les tables, les colonnes, index et définitions de vues. Elle enregistre ensuite la migration ; elle ne recrée pas les tables métier et son rollback est refusé. Le seeder ne crée aucun compte et n’écrase pas des références existantes.

L’outil d’installation ne supprime rien. Une erreur de DDL peut laisser un état partiel ; faire examiner cette base avant toute intervention. Ne pas contourner le contrôle de base vide. Ne pas lancer `migrate:fresh`, `db:wipe`, un DROP ou une restauration par-dessus une base contenant des données.

## Premier administrateur

Créer un compte personnel de bénéficiaire par le formulaire d’inscription. Depuis un client MySQL autorisé, retrouver son identifiant :

```sql
SELECT id, email, role, statut FROM users WHERE email = '<adresse de votre compte>';
```

Après vérification de l’identité et de l’identifiant, promouvoir explicitement cette seule ligne, en remplaçant `<id vérifié>` par sa valeur numérique :

```sql
UPDATE users SET role = 'admin', statut = 'actif', auth_version = auth_version + 1
WHERE id = <id vérifié> AND role = 'beneficiaire';
```

Se déconnecter puis se reconnecter. L’inscription publique ne permet pas de choisir le rôle administrateur. Ne pas laisser un script ou un compte de provisionnement public.

## Données existantes et sauvegardes

Une installation existante ne doit pas recevoir l’outil d’initialisation. Sauvegarder vers un emplacement privé, contrôler le schéma et préparer les évolutions dans de nouvelles migrations testées sur une copie. Les transferts de données personnels restent une opération séparée, autorisée et hors Git.

Le dépôt n’inclut ni l’ancienne application PHP, ni les dumps locaux, ni les captures de validation contenant des données utilisateurs. Les 14 vues adaptent les colonnes et les statuts natifs pour conserver les requêtes des services Laravel sans conversion destructive des données.
