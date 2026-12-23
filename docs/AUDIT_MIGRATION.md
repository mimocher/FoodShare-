# Audit et correspondances FoodShare PHP → Laravel

Audit du 23 décembre 2026. Le projet original est `C:\xampp\htdocs\Projet_FoodShare`. Aucun fichier original ni donnée de `foodshare` n'est utilisé comme cible d'écriture.

## Environnement vérifié

| Élément | Résultat |
|---|---|
| PHP CLI | 8.3.30, `C:\php83\php.exe` |
| PHP XAMPP | 8.2.12 ; Apache inchangé, incompatible avec Laravel 13 |
| Laravel | 13.49.0, squelette 13.0.0 |
| Composer | 2.9.5 |
| Node / npm | 22.19.0 / 10.9.3 |
| MySQL | 8.0.19, 127.0.0.1:3306 |
| PHP extensions | PDO MySQL, OpenSSL, mbstring, XML/DOM, fileinfo, curl, bcmath, zip, tokenizer, session, iconv disponibles |
| Bibliothèques conservées | Leaflet 1.9.4, Chart.js 4.5.1, Dompdf 3.1.6 |

Laravel 13 exige PHP >=8.3 : https://laravel.com/php/docs/13.x/deployment. Le serveur de développement utilise PHP 8.3 séparément de XAMPP.

## Pages : 26 vues, deux téléchargements

Les anciennes URL sont les routes Laravel officielles. Les paramètres GET, les noms de champs, les réponses AJAX et les destinations restent ceux du PHP initial. Le détail d'offre et le chatbot sont des composants/modal, la FAQ est une section ; ils n'ont pas de page autonome à inventer. Aucun écran de réinitialisation de mot de passe n'existe dans l'original.

| Page/ancienne URL | Vue Blade | Controller | Rôles | Fonctions directes | Tables/vues directes |
|---|---|---|---|---|---|
| a-propos.php | `resources/views/visiteur/a-propos.blade.php` | AProposController | public | fs_text, fs_e, fs_url |  |
| admin.php | `resources/views/admin/admin.blade.php` | AdminController | administrateur | fsRequireRole, fs_verify_csrf, fsValidateProfessional, fsTextInput, fsExec, fs_flash, fs_redirect, fsPublicError, fsRows, fsOne, fsPageStart, fsErrors, fs_e, fs_url, fs_text, fs_icon, fsCsrfField, fsSelect, fsField, fsPagination, fsPageEnd | categories, users, fs_donor_profiles, fs_users, verification_history, fs_contact_messages |
| annonce.php | `resources/views/donneur/annonce.blade.php` | AnnonceController | offreur | fsRequireRole, fsDonorProfile, fsOne, fsRows, fs_verify_csrf, fsUploadedPhotos, fsUpdateListing, fsCreateListing, fs_flash, fs_redirect, fsPublicError, fsPageStart, fsErrors, fs_text, fsCsrfField, fsField, fsSelect, fs_e, fs_url, fsPageEnd | fs_offres, fs_listing_allergens, categories, fs_listing_photos, allergens |
| annonces.php | `resources/views/donneur/annonces.blade.php` | AnnoncesController | offreur | fsRequireRole, fsDonorProfile, fs_verify_csrf, fsListingStatus, fs_flash, fs_redirect, fsPublicError, fsOne, fsRows, fsPageStart, fsErrors, fs_e, fs_url, fs_text, fsCsrfField, fsPagination, fsPageEnd | fs_offres, fs_listing_views, fs_commandes |
| beneficiaire.php | `resources/views/beneficiaire/beneficiaire.blade.php` | BeneficiaireController | beneficiaire | fsRequireRole, fsOne, fsGetFavoriteListings, fsGetAvailableListings, fsPageStart, fs_text, fs_e, fs_url, fsOfferSection, fsRows, fs_json_html, fsPageEnd | fs_user_profiles, fs_commandes, fs_offres |
| carte.php | `resources/views/beneficiaire/carte.blade.php` | CarteController | beneficiaire | fsRequireRole, fsOne, fsPageStart, fsPageEnd | fs_user_profiles |
| commandes.php | `resources/views/beneficiaire/commandes.blade.php` | CommandesController | beneficiaire | fsRequireRole, fs_verify_csrf, fsRateDonor, fsCancelReservation, fs_flash, fs_redirect, fsPublicError, fsOne, fsRows, fsPageStart, fsErrors, fs_text, fs_e, fs_url, fsCsrfField, fsSelect, fsField, fsPagination, fsPageEnd | fs_commandes, fs_reviews, fs_offres, fs_donor_profiles, fs_reservation_history |
| comment-ca-marche.php | `resources/views/visiteur/comment-ca-marche.blade.php` | CommentCaMarcheController | public | fs_text, fs_e, fs_url, fs_faq |  |
| conditions.php | `resources/views/visiteur/conditions.blade.php` | ConditionsController | public | fs_text |  |
| confidentialite.php | `resources/views/visiteur/confidentialite.blade.php` | ConfidentialiteController | public | fs_text, fs_e, fs_url |  |
| connexion.php | `resources/views/auth/connexion.blade.php` | ConnexionController | public | fs_current_user, fsRedirectByRole, fs_is_database_available, fs_verify_csrf, fsLoginUser, fsPublicError, fs_t, fs_e, fs_url, fs_text, fs_database_help, fs_csrf_token |  |
| contact.php | `resources/views/visiteur/contact.blade.php` | ContactController | public | fs_is_database_available, fs_current_user, fs_verify_csrf, fs_database_help, fsExec, fsDb, fsPublicError, fs_flash, fs_redirect, fs_text, fs_e, fs_url, fs_csrf_token | contact_messages |
| donneur.php | `resources/views/donneur/donneur.blade.php` | DonneurController | offreur | fsRequireRole, fsDonorProfile, fsGetDonorStatistics, fsPageStart, fs_text, fs_e, fs_url, fsRows, fsPageEnd | fs_notifications, fs_reviews |
| equipe.php | `resources/views/visiteur/equipe.blade.php` | EquipeController | public | fs_text |  |
| favoris.php | `resources/views/beneficiaire/favoris.blade.php` | FavorisController | beneficiaire | fsRequireRole, fsOne, fsGetFavoriteListings, fsPageStart, fs_text, fsOfferSection, fsPagination, fs_json_html, fsPageEnd | fs_favoris |
| index.php | `resources/views/visiteur/index.blade.php` | IndexController | public | fs_text, fs_e, fs_url, fs_icon |  |
| inscription.php | `resources/views/auth/inscription.blade.php` | InscriptionController | public | fs_current_user, fsRedirectByRole, fs_is_database_available, fs_verify_csrf, fsRegisterUser, fs_login_user, fs_flash, fsPublicError, fs_t, fs_e, fs_url, fs_text, fs_database_help, fs_csrf_token |  |
| offres.php | `resources/views/visiteur/offres.blade.php` | OffresController | public | fs_t, fsGetAvailableListings, fsPublicError, fs_e, fs_text, fs_url, fs_icon |  |
| profil-donneur.php | `resources/views/donneur/profil-donneur.blade.php` | ProfilDonneurController | offreur | fsRequireRole, fsOne, fs_verify_csrf, fsCreateDonorProfile, fs_flash, fs_redirect, fsPublicError, fsPageStart, fsLeafletAssets, fsErrors, fs_text, fs_e, fsCsrfField, fsField, fsSelect, fs_url, fsPageEnd | fs_donor_profiles, fs_user_profiles |
| profil.php | `resources/views/compte/profil.blade.php` | ProfilController | beneficiaire, offreur, administrateur | fsRequireRole, fsOne, fs_verify_csrf, fsUpdateUserProfile, fs_flash, fs_redirect, fsPublicError, fsPageStart, fsErrors, fs_text, fs_e, fsCsrfField, fs_url, fsField, fsPageEnd | fs_user_profiles, fs_commandes, fs_users |
| reservations-donneur.php | `resources/views/donneur/reservations-donneur.blade.php` | ReservationsDonneurController | offreur | fsRequireRole, fsDonorProfile, fs_verify_csrf, fsChangeReservation, fsTextInput, fs_flash, fs_redirect, fsPublicError, fsOne, fsRows, fsPageStart, fsErrors, fs_e, fs_url, fs_text, fsCsrfField, fsPagination, fsPageEnd | fs_commandes, fs_offres, fs_users, fs_reservation_history |
| retrait.php | `resources/views/donneur/retrait.blade.php` | RetraitController | offreur | fsRequireRole, fsDonorProfile, fs_verify_csrf, fsValidatePickup, fsTextInput, fs_flash, fs_redirect, fsPublicError, fsPageStart, fsErrors, fs_text, fsCsrfField, fsField, fsPageEnd |  |
| sources.php | `resources/views/visiteur/sources.blade.php` | SourcesController | public | fs_text |  |
| statistiques.php | `resources/views/donneur/statistiques.blade.php` | StatistiquesController | offreur | fsRequireRole, fsDonorProfile, fsReportPeriod, fsPublicError, fsGetDonorStatistics, fsPageStart, fsErrors, fsField, fsSelect, fs_text, fs_e, fs_url, fsPageEnd |  |
| status.php | `resources/views/visiteur/status.blade.php` | StatusController | public | fs_is_database_available, fs_text |  |
| deconnexion.php | auth/deconnexion.blade.php | LogoutController | public/compte | Auth::logout, session invalidate | aucune écriture SQL |
| rapport.php | réponse PDF | ReportController | offreur | fsGenerateDonorPdfReport | statistiques via vues |
| justificatif.php?id= | fichier privé | ProofController | administrateur | Gate downloadProof | business_profiles |

Les dépendances transitives des pages sont dans `audit/functions.json` ; les CSS et JS précis sont dans `audit/pages-routes.json`. Tous les écrans chargent style/offres/responsive/theme/espace et i18n/main/filters/favoris/experience/chatbot/espace ; les membres ajoutent membres + donneur ou beneficiaire, l'admin ajoute admin.css. `map-panel` ajoute Leaflet ; `stats-panel` ajoute Chart.js. HTML, classes, identifiants et ressources sont repris sans refonte.

## Actions et paramètres

| Route | Méthode | Accès/paramètres | Réponse |
|---|---|---|---|
| actions/rechercher_offres.php | GET | public ; q/location/location2/category/sort/donor/lat/lng, availability[], provider[], favorites, ids[], page | offers,total,page,pages,demo ; erreur 503 |
| actions/donneurs-proches.php | GET | bénéficiaire ; city,lat,lng,radius∈1/3/5/10/25 | donors ; erreur 422 |
| actions/reserver.php | POST | bénéficiaire ; offre_id,quantite,csrf_token | 201 JSON ou 303 ; 401/403/409/422/503 |
| actions/toggle_favori.php | POST | bénéficiaire ; offre_id,csrf_token | favorite,offre_id |
| actions/sync-favoris.php | POST | bénéficiaire ; ids[] (100 max),csrf_token | success,favorites ; transaction/déduplication |
| actions/vue.php | POST | public ; offre_id,csrf_token | success ; session+annonce+jour uniques |
| actions/langue.php | POST | public ; language∈fr/en/ar,return,csrf_token | 303, cookie et session |

Tous les POST passent par le middleware CSRF Laravel, avec compatibilité du champ historique `csrf_token`. Les services conservent aussi la vérification historique. Les requêtes de lecture ne modifient pas MySQL.

## Règles métier conservées

Profil donneur obligatoire, validation des professionnels, validation des photos MIME/dimensions/5 Mo, cinq photos maximum, justificatifs privés, gratuité par défaut et paramètres historiques de paiement sur place. Catalogue publié/conforme/en stock/non expiré ; adresse/GPS particulier non publics. Recherche et pagination SQL, favoris locaux et import explicite.

Les demandes en attente consomment le stock. Verrouillage bénéficiaire → annonce → réservation, trois demandes actives maximum, une demande active par bénéficiaire/annonce. Confirmation automatique/manuelle ; annulation avant le créneau, refus motivé, absence après le créneau ; chaque restitution est unique. Code hexadécimal de six caractères, remise réelle et créneau obligatoires, usage unique ; avis uniquement après retrait, un avis par auteur/réservation. Statistiques sans mélange des unités, PDF Dompdf avec PHP et ressources distantes désactivés.

Authentification : rôles SQL conservés (`beneficiaire`, `donneur_particulier`, `donneur_pro`, `moderateur`, `admin`). Les 14 vues conservent les alias historiques `offreur`, `administrateur`, `active`, `recuperee`. Aucune inscription publique admin. Le statut actif est relu pour chaque requête. Les dix hashes bcrypt initiaux sont conservés ; aucun mot de passe réel n'est documenté.

## Base de données

23 tables et 14 vues copiées dans `foodshare_laravel` et `foodshare_laravel_test`. Le fichier `audit/database-copy.json` donne chaque comptage et empreinte canonique de toutes les colonnes de chaque ligne. `audit/database-schema.json` contient colonnes, index, contraintes et relations ; `database/schema/baseline-tables.json` et `baseline-views.json` conservent les définitions natives. La sauvegarde complète est privée : `storage/app/migration/foodshare-backup.sql`. Les tables sont importées dans l'ordre des dépendances sans désactiver les clés étrangères. Les vues ciblent exclusivement la copie et utilisent SQL SECURITY INVOKER. Aucun trigger/routine/événement à copier n'a été trouvé.

La baseline Laravel vérifie tables et vues existantes ; elle ne les recrée pas et ajoute seulement la table technique `migrations`. Les différences de présentation SHOW CREATE (`AUTO_INCREMENT` courant, CHARACTER SET utf8mb4 redondant) sont normalisées. Les collations des colonnes/tables restent intactes ; la collation de connexion est alignée sur `utf8mb4_general_ci` utilisée par les littéraux des vues d'origine. Toute divergence réelle arrête la baseline. Son rollback est refusé pour protéger les données.

## Architecture et fichiers

23 modèles Eloquent déclarent noms de tables, clés, casts et absence de timestamps automatiques ; la base garde ses dates natives. Le pivot listing_allergens est manipulé via la relation many-to-many (sa clé est composite). Auth et autorisations utilisent Eloquent ; les SQL métier historiques complexes sont conservés dans les services sur la connexion Laravel et DB::transaction. Il ne s'agit pas d'une réécriture de toutes les requêtes en Eloquent.

Trois policies : ListingPolicy, ReservationPolicy, BusinessProfilePolicy. Trois middleware : RequireRole, FoodShareCsrf, SecurityHeaders. FoodShareRequest contrôle les types d'entrée ; les validations métier détaillées gardent leurs messages dans les services. Les helpers de compatibilité délèguent aux services et aux mécanismes Laravel.

Les ressources publiques sont dans public/assets et public/uploads (URL conservées). Les trois justificatifs initiaux sont copiés dans storage/app/private/verification ; leurs chemins SQL historiques sont résolus par fs_storage_path sans modification des enregistrements. Les caches PDF sont privés. Aucun lien public vers les justificatifs n'est créé.

## Différences techniques justifiées

- Sessions PHP remplacées par Laravel, cookie `foodshare_laravel_session` séparé ; rotation de session/CSRF à la connexion, invalidation à la déconnexion.
- Headers/exit remplacés par réponses Laravel ; les réponses de redirection/JSON sont réémises sans être absorbées par les catch métier.
- Comptage des vues : correction uniquement dans la copie de la parenthèse SQL mal placée dans `fsRecordView` ; déduplication testée.
- La portée des composants Blade a été adaptée pour reproduire le pied de page exact de chaque espace, sans ajouter de liens.
- Le refus CSRF conserve un statut 403 et les messages existants. Les méthodes non prévues sont refusées par le routeur Laravel (405).
- Les fichiers Composer/Vite du squelette ne pilotent pas l'interface ; npm run build vérifie les 39 ressources originales et produit uniquement un manifeste. Aucun framework CSS ajouté aux pages.

Les sources originales sont archivées pour comparaison dans le stockage privé ; elles ne sont jamais incluses par les Controllers de production. Les scripts historiques restent archivés localement et sont exclus de GitHub. Une installation neuve utilise les outils autonomes décrits dans INSTALLATION_LARAVEL.md.

Isolation navigateur : les cookies Laravel de session et de langue sont respectivement foodshare_laravel_session et foodshare_laravel_language. Les cookies de l'application originale ne sont pas écrasés.
