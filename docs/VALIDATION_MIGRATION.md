# Validation de la migration FoodShare

Vérifications exécutées le **23 décembre 2026**, sur Laravel 13.49.0, PHP 8.3.30, MySQL 8.0.19 et Chrome local.

## Résultats automatisés

| Vérification | Résultat |
|---|---|
| Laravel/PHPUnit | 11 tests réussis, 33 assertions ; neuf tests de contrats de migration ajoutés |
| Parcours HTTP/MySQL réels | 110 contrôles réussis |
| Concurrence et expiration | 12 contrôles réussis, processus PHP indépendants |
| Interactions navigateur | 18 contrôles réussis, aucune exception JavaScript |
| Isolation du cookie de langue | token, cookie propre et préférence persistante vérifiés ; cookie PHP non écrasé |
| PHP/Composer | exigences de plateforme satisfaites ; composer audit sans avis de vulnérabilité sur le lock vérifié |
| Front statique | 39 ressources assets identiques à l'original, contrôlées par SHA-256 |
| Conservation | 1 159 fichiers source contrôlés sans changement ; toutes les données des 23 tables originales et de la copie principale identiques aux empreintes initiales |

Les onze tests Laravel comprennent les deux tests de démarrage du squelette et neuf tests spécifiques : base isolée, colonne/roles/mots de passe, traductions, échappement HTML/JSON, GPS, périodes de rapports, mapping des colonnes, routes/rôles et rollback transactionnel. Les comptes existants sont conservés par comparaison des hashes et des données ; les connexions avec mots de passe connus sont exercées sur des comptes de test générés, sans exposer les secrets réels.

## Parcours et sécurité couverts

Les contrôles HTTP exercent toutes les pages publiques et privées, inscription, connexion/déconnexion, rôles, interdiction d'inscription admin, profil donneur, upload image, publication/recherche, confidentialité GPS/adresse, favoris/import, réservation et stock, annulation idempotente, confirmation manuelle, retrait/code unique, avis unique, compte suspendu/réactivé, professionnels/justificatifs, catégories, contact, langues/RTL et PDF.

Les accès privés, CSRF absent, recherche contenant du SQL, HTML utilisateur, faux MIME image, téléchargement admin et URL directe des justificatifs sont vérifiés. Les protections Laravel restent actives. Ces cas sont des contrôles de non-régression ciblés, sans prétention d'audit de sécurité exhaustif. Les écritures de test utilisent uniquement foodshare_laravel_test ; la livraison réelle d'e-mails est désactivée sur les tests.

La concurrence vérifie la dernière portion, l'absence de stock négatif, la limite de trois demandes, les doublons simultanés, l'usage unique du code, l'historique de remise et les expirations/restaurations idempotentes.

Le navigateur exerce cartes d'annonces, thème et persistance, menu mobile, favoris visiteurs, modale, chatbot FAQ, sélecteur de langue, connexion bénéficiaire, Leaflet/recherche GPS, formulaire de réservation avec CSRF, déconnexion et cinq graphiques Chart.js.

## Comparaisons visuelles

| Jeu de données | Paires PHP/Laravel | DOM normalisé identique | PNG strictement identiques |
|---|---:|---:|---:|
| Copie intacte des données originales, 26 vues | 468 | 468 | 463 |
| Fixtures actives : catalogue, détail public, réservation membre, carte et statistiques | 90 | 90 | 90 |

**558 paires, soit 1 116 captures finales**, couvrant 1440/768/390 pixels, français/anglais/arabe RTL et les thèmes clair/sombre. Pour chaque vue, un rôle autorisé identique est utilisé. Les cookies, origines et tokens sont normalisés dans la comparaison DOM ; les textes, liens, champs, langues, directions, dimensions et données de graphiques sont comparés. Les PNG sont décodés pour comparer les pixels. Les cinq cas de fixtures ont chacun les 18 combinaisons.

Les annonces de la copie originale sont expirées à la date du contrôle : elles n'ont pas été rajeunies. Le jeu de test actif complète donc la vérification des cartes, images, modales et formulaires. Les mêmes photos générées ont été copiées dans la référence de test privée avant la mesure finale.

### Écarts finaux mesurés

| Page | Largeur | Langue | Thème | Pixels différents | Écart maximal par canal (0–255) | Pixels de l'image |
|---|---:|---|---|---:|---:|---:|
| admin | 1440 | fr | dark | 41 | 2 | 6922650 |
| admin | 1440 | en | dark | 41 | 2 | 6922650 |
| admin | 1440 | fr | light | 26 | 2 | 6922650 |
| admin | 1440 | ar | light | 13 | 1 | 6968250 |
| annonces | 768 | fr | dark | 5 | 5 | 1050435 |

Ces cinq différences concernent 5 à 41 pixels selon la capture, avec un DOM et des dimensions identiques. Le HTML/CSS/JS et les ressources sont conservés ; ces variations très faibles du rendu Chrome n'ont pas été masquées dans les mesures. **L'identité pixel par pixel n'est donc pas annoncée pour toutes les captures.** Les 90 paires de fixtures sont strictement identiques.

### Écarts corrigés pendant la validation

| Écart | Correction |
|---|---|
| Littéraux des vues SQL incompatibles avec la collation Laravel par défaut | Connexion alignée sur utf8mb4_general_ci ; colonnes, tables et données inchangées |
| Portée de variables différente entre include PHP et composant Blade | Pied de page reproduit pour chaque espace, sans liens supplémentaires |
| Capture avant la fin des recherches AJAX | Attente explicite des requêtes et chargement des images avant mesure |
| Photos de test absentes de la référence PHP privée | Synchronisation des seules photos de fixtures vers cette référence |
| SQL invalide du comptage des vues dans le PHP source | Parenthèse corrigée uniquement dans ListingService ; déduplication testée |
| Téléchargement binaire et ajout d'en-têtes | Middleware compatible avec BinaryFileResponse, accès admin maintenu |
| Cookie langue partagé entre les deux applications | Cookie Laravel distinct, préférence PHP existante lue en secours |

## Références et limites pratiques

- Captures principales et rapport détaillé : storage/app/migration/visual/.
- Captures actives et rapport : storage/app/migration/visual-fixtures/.
- HTTP : storage/app/migration/functional/report.json.
- Concurrence : storage/app/migration/concurrency-report.json.
- Interactions : storage/app/migration/browser-interactions-report.json.
- Synthèse sans secrets : docs/audit/validation-summary.json.
- Preuve fichiers/données : docs/audit/preservation-final.json.

La référence est une copie privée du code PHP original reliée en lecture seule aux mêmes copies MySQL. Les POST métier et ressources externes sont bloqués pendant les captures ; les formulaires et écritures sont vérifiés dans les suites HTTP/navigateur isolées. Les animations sont figées uniquement dans le comparateur. Les captures ne valident pas la disponibilité Internet des tuiles OSM, la livraison réelle d'e-mails, un déploiement public ou toutes les versions de navigateurs. Les commandes d'expiration sont testées ; aucune tâche Windows n'est activée automatiquement pendant la migration.

L'application emploie Laravel pour routes, Controllers, Blade, sessions, CSRF, Auth, autorisations, modèles et migrations. Les SQL métier hérités restent majoritairement PDO sur la connexion/transaction Laravel afin de préserver leurs résultats. Aucune réécriture totale en Eloquent ni fidélité parfaite n'est revendiquée. Aucun changement n'a été publié sur GitHub.

## Vérification complémentaire du PDF

Le même rapport donneur, sur les mêmes données copiées et la même période 2000–2101, a été produit avec le code PHP original et avec Laravel. Les deux PDF font 23 226 octets. Leur contenu binaire est identique après normalisation des seules métadonnées de création/modification et identifiants de document. Empreinte normalisée : `3c7af42a48a01341bd5fd923fde1671f24734ab73d9904d9a8e72a3fbdcb136e`. Fichiers privés : storage/app/migration/pdf-original.pdf et pdf-laravel.pdf ; preuve : pdf-parity-report.json.

La vérification de syntaxe finale a également contrôlé 126 fichiers PHP sans erreur, avant ajout des deux petits scripts de comparaison PDF (eux-mêmes exécutés avec succès).
