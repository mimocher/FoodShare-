# Fonctions personnalisées PHP → Laravel

79 fonctions de présentation/métier sont des méthodes de neuf services. Les fonctions d'infrastructure du bootstrap sont adaptées dans app/Support/core.php ; la logique n'est pas dupliquée dans les helpers. Les contrôleurs utilisent Laravel Request, les sessions et Auth ; les signatures métier historiques restent disponibles pour les templates.

## Tableau de correspondance

| Fonction originale | Ancien chemin | Méthode/classe Laravel | Nouveau chemin |
|---|---|---|---|
| fsDb | includes/auth.php | AuthService::fsDb | app/Services/AuthService.php |
| fsRows | includes/auth.php | AuthService::fsRows | app/Services/AuthService.php |
| fsOne | includes/auth.php | AuthService::fsOne | app/Services/AuthService.php |
| fsExec | includes/auth.php | AuthService::fsExec | app/Services/AuthService.php |
| fsTransaction | includes/auth.php | AuthService::fsTransaction | app/Services/AuthService.php |
| fsHashPassword | includes/auth.php | AuthService::fsHashPassword | app/Services/AuthService.php |
| fsVerifyPassword | includes/auth.php | AuthService::fsVerifyPassword | app/Services/AuthService.php |
| fsTextInput | includes/auth.php | AuthService::fsTextInput | app/Services/AuthService.php |
| fsRegisterUser | includes/auth.php | AuthService::fsRegisterUser | app/Services/AuthService.php |
| fsLoginUser | includes/auth.php | AuthService::fsLoginUser | app/Services/AuthService.php |
| fsRoleHome | includes/auth.php | AuthService::fsRoleHome | app/Services/AuthService.php |
| fsRedirectByRole | includes/auth.php | AuthService::fsRedirectByRole | app/Services/AuthService.php |
| fsRequireRole | includes/auth.php | AuthService::fsRequireRole | app/Services/AuthService.php |
| fsAssertActor | includes/auth.php | AuthService::fsAssertActor | app/Services/AuthService.php |
| fsPublicError | includes/auth.php | AuthService::fsPublicError | app/Services/AuthService.php |
| fsNotify | includes/auth.php | AuthService::fsNotify | app/Services/AuthService.php |
| fsValidateImageUpload | includes/listings.php | ListingService::fsValidateImageUpload | app/Services/ListingService.php |
| fsStoreUpload | includes/listings.php | ListingService::fsStoreUpload | app/Services/ListingService.php |
| fsUploadedPhotos | includes/listings.php | ListingService::fsUploadedPhotos | app/Services/ListingService.php |
| fsCoordinates | includes/listings.php | ListingService::fsCoordinates | app/Services/ListingService.php |
| fsSaveDonorLocation | includes/listings.php | ListingService::fsSaveDonorLocation | app/Services/ListingService.php |
| fsCreateDonorProfile | includes/listings.php | ListingService::fsCreateDonorProfile | app/Services/ListingService.php |
| fsCanPublish | includes/listings.php | ListingService::fsCanPublish | app/Services/ListingService.php |
| fsDate | includes/listings.php | ListingService::fsDate | app/Services/ListingService.php |
| fsValidateListingData | includes/listings.php | ListingService::fsValidateListingData | app/Services/ListingService.php |
| fsWriteListing | includes/listings.php | ListingService::fsWriteListing | app/Services/ListingService.php |
| fsCreateListing | includes/listings.php | ListingService::fsCreateListing | app/Services/ListingService.php |
| fsUpdateListing | includes/listings.php | ListingService::fsUpdateListing | app/Services/ListingService.php |
| fsListingStatus | includes/listings.php | ListingService::fsListingStatus | app/Services/ListingService.php |
| fsCalculateDistance | includes/listings.php | ListingService::fsCalculateDistance | app/Services/ListingService.php |
| fsPublicListingWhere | includes/listings.php | ListingService::fsPublicListingWhere | app/Services/ListingService.php |
| fsListingPayload | includes/listings.php | ListingService::fsListingPayload | app/Services/ListingService.php |
| fsGetAvailableListings | includes/listings.php | ListingService::fsGetAvailableListings | app/Services/ListingService.php |
| fsGetNearbyDonors | includes/listings.php | ListingService::fsGetNearbyDonors | app/Services/ListingService.php |
| fsRecordView | includes/listings.php | ListingService::fsRecordView | app/Services/ListingService.php |
| fsGetFavoriteListings | includes/listings.php | ListingService::fsGetFavoriteListings | app/Services/ListingService.php |
| fsNativeListingColumns | includes/listings.php | ListingService::fsNativeListingColumns | app/Services/ListingService.php |
| fsAddFavorite | includes/reservations.php | ReservationService::fsAddFavorite | app/Services/ReservationService.php |
| fsRemoveFavorite | includes/reservations.php | ReservationService::fsRemoveFavorite | app/Services/ReservationService.php |
| fsCheckReservationLimit | includes/reservations.php | ReservationService::fsCheckReservationLimit | app/Services/ReservationService.php |
| fsCheckAvailability | includes/reservations.php | ReservationService::fsCheckAvailability | app/Services/ReservationService.php |
| fsReservationHistory | includes/reservations.php | ReservationService::fsReservationHistory | app/Services/ReservationService.php |
| fsCreateReservation | includes/reservations.php | ReservationService::fsCreateReservation | app/Services/ReservationService.php |
| fsLockedReservation | includes/reservations.php | ReservationService::fsLockedReservation | app/Services/ReservationService.php |
| fsChangeReservation | includes/reservations.php | ReservationService::fsChangeReservation | app/Services/ReservationService.php |
| fsCancelReservation | includes/reservations.php | ReservationService::fsCancelReservation | app/Services/ReservationService.php |
| fsValidatePickup | includes/reservations.php | ReservationService::fsValidatePickup | app/Services/ReservationService.php |
| fsRateDonor | includes/reservations.php | ReservationService::fsRateDonor | app/Services/ReservationService.php |
| fsExpireReservations | includes/reservations.php | ReservationService::fsExpireReservations | app/Services/ReservationService.php |
| fsUpdateUserProfile | includes/reservations.php | ReservationService::fsUpdateUserProfile | app/Services/ReservationService.php |
| fsNewPickupCode | includes/reservations.php | ReservationService::fsNewPickupCode | app/Services/ReservationService.php |
| fsReportPeriod | includes/statistics.php | StatisticsService::fsReportPeriod | app/Services/StatisticsService.php |
| fsGetDonorStatistics | includes/statistics.php | StatisticsService::fsGetDonorStatistics | app/Services/StatisticsService.php |
| fsGenerateDonorPdfReport | includes/statistics.php | StatisticsService::fsGenerateDonorPdfReport | app/Services/StatisticsService.php |
| fsValidateProfessional | includes/statistics.php | StatisticsService::fsValidateProfessional | app/Services/StatisticsService.php |
| fs_offers | includes/repository.php | CatalogueService::fs_offers | app/Services/CatalogueService.php |
| fs_normalize | includes/repository.php | CatalogueService::fs_normalize | app/Services/CatalogueService.php |
| fs_format_availability | includes/repository.php | CatalogueService::fs_format_availability | app/Services/CatalogueService.php |
| fs_filter_offers | includes/repository.php | CatalogueService::fs_filter_offers | app/Services/CatalogueService.php |
| fs_favorite_ids | includes/repository.php | CatalogueService::fs_favorite_ids | app/Services/CatalogueService.php |
| fs_profiles_available | includes/repository.php | CatalogueService::fs_profiles_available | app/Services/CatalogueService.php |
| fs_categories | includes/repository.php | CatalogueService::fs_categories | app/Services/CatalogueService.php |
| fs_locale | includes/i18n.php | TranslationService::fs_locale | app/Services/TranslationService.php |
| fs_dictionary | includes/i18n.php | TranslationService::fs_dictionary | app/Services/TranslationService.php |
| fs_t | includes/i18n.php | TranslationService::fs_t | app/Services/TranslationService.php |
| fs_text | includes/i18n.php | TranslationService::fs_text | app/Services/TranslationService.php |
| fs_json_html | includes/i18n.php | TranslationService::fs_json_html | app/Services/TranslationService.php |
| fs_faq | includes/faq.php | FaqService::fs_faq | app/Services/FaqService.php |
| fsPageStart | includes/space-ui.php | PresentationService::fsPageStart | app/Services/PresentationService.php |
| fsPageEnd | includes/space-ui.php | PresentationService::fsPageEnd | app/Services/PresentationService.php |
| fsErrors | includes/space-ui.php | PresentationService::fsErrors | app/Services/PresentationService.php |
| fsField | includes/space-ui.php | PresentationService::fsField | app/Services/PresentationService.php |
| fsSelect | includes/space-ui.php | PresentationService::fsSelect | app/Services/PresentationService.php |
| fsCsrfField | includes/space-ui.php | PresentationService::fsCsrfField | app/Services/PresentationService.php |
| fsPagination | includes/space-ui.php | PresentationService::fsPagination | app/Services/PresentationService.php |
| fsDonorProfile | includes/space-ui.php | PresentationService::fsDonorProfile | app/Services/PresentationService.php |
| fsLeafletAssets | includes/space-ui.php | PresentationService::fsLeafletAssets | app/Services/PresentationService.php |
| fsOfferSection | includes/space-ui.php | PresentationService::fsOfferSection | app/Services/PresentationService.php |
| fs_icon | includes/icons.php | IconService::fs_icon | app/Services/IconService.php |
| fs_e | includes/bootstrap.php | fs_e + services Laravel | app/Support/core.php |
| fs_url | includes/bootstrap.php | fs_url + services Laravel | app/Support/core.php |
| fs_csrf_token | includes/bootstrap.php | fs_csrf_token + services Laravel | app/Support/core.php |
| fs_verify_csrf | includes/bootstrap.php | fs_verify_csrf + services Laravel | app/Support/core.php |
| fs_current_user | includes/bootstrap.php | fs_current_user + services Laravel | app/Support/core.php |
| fs_login_user | includes/bootstrap.php | fs_login_user + services Laravel | app/Support/core.php |
| fs_flash | includes/bootstrap.php | fs_flash + services Laravel | app/Support/core.php |
| fs_flashes | includes/bootstrap.php | fs_flashes + services Laravel | app/Support/core.php |
| fs_redirect | includes/bootstrap.php | fs_redirect + services Laravel | app/Support/core.php |
| fs_json | includes/bootstrap.php | fs_json + services Laravel | app/Support/core.php |
| fs_database | includes/bootstrap.php | fs_database + services Laravel | app/Support/core.php |
| fs_is_database_available | includes/bootstrap.php | fs_is_database_available + services Laravel | app/Support/core.php |
| fs_database_help | includes/bootstrap.php | fs_database_help + services Laravel | app/Support/core.php |

## `fsDb`

Obtenir la connexion PDO centrale.

- Origine : `includes/auth.php`.
- Destination : `AuthService::fsDb` dans `app/Services/AuthService.php`.
- Paramètres : `()`.
- Retour : `PDO` — PDO disponible.
- Utilisation : contact.php.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : fs_database, fs_database_help.

Traitement :

1. Obtenir la connexion par DB::connection().
2. Récupérer son PDO pour partager la même transaction que Laravel.
3. Renvoyer cette instance sans connexion parallèle.

Exécution : `AuthService::fsDb(...)` à l’emplacement de `fsDb(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsDb(): PDO {
 $db=fs_database(); if(!$db)throw new RuntimeException(fs_database_help()); return $db;
}
```

## `fsRows`

Lire plusieurs lignes par requête préparée.

- Origine : `includes/auth.php`.
- Destination : `AuthService::fsRows` dans `app/Services/AuthService.php`.
- Paramètres : `(string $sql,array $args=[])`.
- Retour : `array` — Liste de lignes, éventuellement vide.
- Utilisation : admin.php, annonce.php, annonces.php, beneficiaire.php, commandes.php, donneur.php, reservations-donneur.php.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : fsDb.

Traitement :

1. Préparer le SQL
2. Lier les paramètres puis exécuter
3. Récupérer les lignes associatives.

Exécution : `AuthService::fsRows(...)` à l’emplacement de `fsRows(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsRows(string $sql,array $args=[]): array {
 $s=fsDb()->prepare($sql);$s->execute($args);return $s->fetchAll();
}
```

## `fsOne`

Lire une ligne métier optionnelle.

- Origine : `includes/auth.php`.
- Destination : `AuthService::fsOne` dans `app/Services/AuthService.php`.
- Paramètres : `(string $sql,array $args=[])`.
- Retour : `?array` — Ligne associative ou null.
- Utilisation : admin.php, annonce.php, annonces.php, beneficiaire.php, carte.php, commandes.php, favoris.php, profil-donneur.php, profil.php, reservations-donneur.php.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : fsRows.

Traitement :

1. Déléguer à fsRows
2. Prendre le premier résultat
3. Renvoyer null en son absence.

Exécution : `AuthService::fsOne(...)` à l’emplacement de `fsOne(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsOne(string $sql,array $args=[]): ?array { return fsRows($sql,$args)[0]??null; }
```

## `fsExec`

Exécuter une écriture préparée.

- Origine : `includes/auth.php`.
- Destination : `AuthService::fsExec` dans `app/Services/AuthService.php`.
- Paramètres : `(string $sql,array $args=[])`.
- Retour : `int` — Nombre de lignes affectées.
- Utilisation : admin.php, contact.php.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : fsDb.

Traitement :

1. Préparer le SQL
2. Exécuter avec les valeurs liées
3. Renvoyer le nombre de lignes affectées.

Exécution : `AuthService::fsExec(...)` à l’emplacement de `fsExec(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsExec(string $sql,array $args=[]): int {
 $s=fsDb()->prepare($sql);$s->execute($args);return $s->rowCount();
}
```

## `fsTransaction`

Rendre atomique un traitement composé.

- Origine : `includes/auth.php`.
- Destination : `AuthService::fsTransaction` dans `app/Services/AuthService.php`.
- Paramètres : `(callable $work)`.
- Retour : `mixed` — Résultat du traitement fourni.
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : fsDb.

Traitement :

1. Déléguer à DB::connection()->transaction().
2. Exécuter le callback avec le PDO partagé.
3. Valider si le callback réussit, annuler sinon et propager l’exception.

Exécution : `AuthService::fsTransaction(...)` à l’emplacement de `fsTransaction(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsTransaction(callable $work): mixed {
 $db=fsDb();$db->beginTransaction();
 try {$result=$work($db);$db->commit();return $result;}
 catch(Throwable $e){if($db->inTransaction())$db->rollBack();throw $e;}
}
```

## `fsHashPassword`

Valider puis hacher un mot de passe.

- Origine : `includes/auth.php`.
- Destination : `AuthService::fsHashPassword` dans `app/Services/AuthService.php`.
- Paramètres : `(string $password)`.
- Retour : `string` — Hachage sécurisé utilisable par password_verify.
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : strlen, preg_match, password_hash.
- Dépendances : aucune fonction FoodShare supplémentaire.

Traitement :

1. Contrôler 10 à 72 octets
2. Exiger majuscule, minuscule, chiffre et symbole
3. Hacher avec PASSWORD_DEFAULT.

Exécution : `AuthService::fsHashPassword(...)` à l’emplacement de `fsHashPassword(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsHashPassword(string $password): string {
 if(strlen($password)<10||strlen($password)>72||!preg_match('/[a-z]/',$password)||!preg_match('/[A-Z]/',$password)||!preg_match('/[0-9]/',$password)||!preg_match('/[^a-zA-Z0-9]/',$password))
  throw new InvalidArgumentException('Mot de passe : 10 à 72 octets, majuscule, minuscule, chiffre et symbole.');
 return password_hash($password,PASSWORD_DEFAULT);
}
```

## `fsVerifyPassword`

Comparer un secret fourni à un hachage.

- Origine : `includes/auth.php`.
- Destination : `AuthService::fsVerifyPassword` dans `app/Services/AuthService.php`.
- Paramètres : `(string $password,string $hash)`.
- Retour : `bool` — Vrai seulement si le secret correspond.
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : strlen, password_verify.
- Dépendances : aucune fonction FoodShare supplémentaire.

Traitement :

1. Refuser vide ou taille excessive
2. Appeler password_verify
3. Renvoyer le résultat booléen.

Exécution : `AuthService::fsVerifyPassword(...)` à l’emplacement de `fsVerifyPassword(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsVerifyPassword(string $password,string $hash): bool {
 return $password!=='' && strlen($password)<=1024 && password_verify($password,$hash);
}
```

## `fsTextInput`

Valider un champ texte métier.

- Origine : `includes/auth.php`.
- Destination : `AuthService::fsTextInput` dans `app/Services/AuthService.php`.
- Paramètres : `(array $data,string $key,int $max,bool $required=true)`.
- Retour : `string` — Texte validé.
- Utilisation : admin.php, reservations-donneur.php, retrait.php.
- Fonctions natives : is_string, trim, mb_strlen.
- Dépendances : aucune fonction FoodShare supplémentaire.

Traitement :

1. Lire le champ et imposer un texte
2. Retirer les espaces de bord
3. Vérifier présence et longueur Unicode.

Exécution : `AuthService::fsTextInput(...)` à l’emplacement de `fsTextInput(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsTextInput(array $data,string $key,int $max,bool $required=true): string {
 $value=$data[$key]??'';if(!is_string($value))throw new InvalidArgumentException('Champ invalide : '.$key);
 $value=trim($value);
 if(($required&&$value==='')||mb_strlen($value)>$max)throw new InvalidArgumentException('Champ manquant ou trop long : '.$key);
 return $value;
}
```

## `fsRegisterUser`

Créer un compte et son profil personnel.

- Origine : `includes/auth.php`.
- Destination : `AuthService::fsRegisterUser` dans `app/Services/AuthService.php`.
- Paramètres : `(array $data)`.
- Retour : `array` — Utilisateur sans le hachage destiné à ouvrir la session.
- Utilisation : inscription.php.
- Fonctions natives : strtolower, filter_var, preg_match, in_array, is_string.
- Dépendances : fsTextInput, fsHashPassword, fsTransaction, fsExec, fsDb, fsOne.

Traitement :

1. Valider identité, ville, téléphone, rôle et consentement
2. Valider puis hacher le mot de passe
3. Insérer compte et profil dans une transaction.

Exécution : `AuthService::fsRegisterUser(...)` à l’emplacement de `fsRegisterUser(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsRegisterUser(array $data): array {
 $nom=fsTextInput($data,'nom',100);$prenom=fsTextInput($data,'prenom',100);$email=strtolower(fsTextInput($data,'email',190));
 if(!filter_var($email,FILTER_VALIDATE_EMAIL))throw new InvalidArgumentException('Adresse e-mail invalide.');
 $city=fsTextInput($data,'ville',100);$phone=fsTextInput($data,'telephone',30,false);
 if($phone!==''&&!preg_match('/^[+0-9(). -]{6,30}$/',$phone))throw new InvalidArgumentException('Téléphone invalide.');
 $role=$data['role']??'';$type=null;
 if($role==='donneur_particulier'){$role='offreur';$type='particulier';}
 elseif($role==='donneur_professionnel'){$role='offreur';$type='commerce';}
 elseif($role==='offreur'){$type=$data['type_offreur']??'';if(!in_array($type,['particulier','commerce','association'],true))throw new InvalidArgumentException('Type de donneur invalide.');}
 elseif($role!=='beneficiaire')throw new InvalidArgumentException('Rôle non autorisé.');
 $password=$data['password']??null;
 if(!is_string($password)||$password!==($data['password_confirmation']??null))throw new InvalidArgumentException('Les deux mots de passe doivent correspondre.');
 if(($data['accept_conditions']??'')!=='1')throw new InvalidArgumentException('Acceptez les conditions de partage.');
 $hash=fsHashPassword($password);
 try {
  return fsTransaction(function()use($nom,$prenom,$email,$role,$type,$city,$phone,$hash): array {
   fsExec("INSERT INTO users(nom,prenom,email,mot_de_passe,role,ville,telephone,statut) VALUES(?,?,?,?,?,?,?,'actif')",[$nom,$prenom,$email,$hash,$role==='offreur'?($type==='particulier'?'donneur_particulier':'donneur_pro'):$role,$city,$phone]);
   $id=(int)fsDb()->lastInsertId();
   return fsOne('SELECT id,nom,prenom,email,role,type_offreur,statut FROM fs_users WHERE id=?',[$id]);
  });
 }catch(PDOException $e){if(($e->errorInfo[1]??0)===1062)throw new InvalidArgumentException('Cette adresse e-mail est déjà utilisée.');throw $e;}
}
```

## `fsLoginUser`

Authentifier un utilisateur et ouvrir sa session.

- Origine : `includes/auth.php`.
- Destination : `AuthService::fsLoginUser` dans `app/Services/AuthService.php`.
- Paramètres : `(string $email,string $password)`.
- Retour : `array` — Utilisateur authentifié.
- Utilisation : connexion.php.
- Fonctions natives : strtolower, trim, filter_var, strlen, hash, strtotime, time, password_needs_rehash.
- Dépendances : fsExec, fsTransaction, fsOne, fsVerifyPassword, fsHashPassword, fs_login_user.

Traitement :

1. Contrôler les tentatives sous verrou
2. Vérifier hachage et statut du compte
3. Réinitialiser le compteur, rehacher si nécessaire et ouvrir la session.

Exécution : `AuthService::fsLoginUser(...)` à l’emplacement de `fsLoginUser(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsLoginUser(string $email,string $password): array {
 $email=strtolower(trim($email));
 if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>190)throw new InvalidArgumentException('Identifiants incorrects.');
 $key=hash('sha256',$email);
 fsExec('INSERT IGNORE INTO auth_attempts(attempt_key,failures,window_start) VALUES(?,0,NOW())',[$key]);
 // Le verrou empêche de contourner la limite avec plusieurs sessions simultanées.
 $user=fsTransaction(function()use($key,$email,$password): ?array {
  $a=fsOne('SELECT * FROM fs_auth_attempts WHERE cle=? FOR UPDATE',[$key]);
  $count=strtotime($a['fenetre'])<time()-300?0:(int)$a['tentatives'];
  if($count>=10)throw new DomainException('Trop de tentatives. Patientez cinq minutes.');
  $u=fsOne('SELECT * FROM fs_users WHERE email=?',[$email]);
  $hash=$u['password_hash']??'$2y$10$qV3ZvOEHt6EavpC/MGPxB.WS6wnezRoPtvyml9AoMw0ZIkCMaFObq';
  $valid=fsVerifyPassword($password,$hash);
  if(!$u||!$valid||$u['statut']!=='actif'){
   fsExec('UPDATE auth_attempts SET failures=?,window_start=IF(?=0,NOW(),window_start) WHERE attempt_key=?',[$count+1,$count,$key]);return null;
  }
  fsExec('UPDATE auth_attempts SET failures=0,window_start=NOW() WHERE attempt_key=?',[$key]);return $u;
 });
 if(!$user)throw new DomainException('Adresse e-mail ou mot de passe incorrect, ou compte indisponible.');
 if(password_needs_rehash($user['password_hash'],PASSWORD_DEFAULT)){
  try{fsExec('UPDATE users SET mot_de_passe=? WHERE id=?',[fsHashPassword($password),$user['id']]);}catch(InvalidArgumentException $e){}
 }
 fs_login_user($user);return $user;
}
```

## `fsRoleHome`

Choisir la destination d’un rôle.

- Origine : `includes/auth.php`.
- Destination : `AuthService::fsRoleHome` dans `app/Services/AuthService.php`.
- Paramètres : `(array $user)`.
- Retour : `string` — Route locale autorisée.
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : fsOne.

Traitement :

1. Reconnaître administrateur ou donneur
2. Vérifier l’existence du profil donneur
3. Choisir le tableau de bord ou la configuration initiale.

Exécution : `AuthService::fsRoleHome(...)` à l’emplacement de `fsRoleHome(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsRoleHome(array $user): string {
 if($user['role']==='administrateur')return 'admin.php';
 if($user['role']==='offreur')return fsOne('SELECT user_id FROM fs_donor_profiles WHERE user_id=?',[$user['id']])?'donneur.php':'profil-donneur.php';
 return 'beneficiaire.php';
}
```

## `fsRedirectByRole`

Rediriger après authentification.

- Origine : `includes/auth.php`.
- Destination : `AuthService::fsRedirectByRole` dans `app/Services/AuthService.php`.
- Paramètres : `(array $user)`.
- Retour : `never` — Aucun retour, fin de requête.
- Utilisation : connexion.php, inscription.php.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : fs_redirect, fsRoleHome.

Traitement :

1. Déterminer la route avec fsRoleHome
2. Construire l’URL locale
3. Envoyer une redirection 303 et arrêter.

Exécution : `AuthService::fsRedirectByRole(...)` à l’emplacement de `fsRedirectByRole(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsRedirectByRole(array $user): never {fs_redirect(fsRoleHome($user));}
```

## `fsRequireRole`

Protéger une route HTTP privée.

- Origine : `includes/auth.php`.
- Destination : `AuthService::fsRequireRole` dans `app/Services/AuthService.php`.
- Paramètres : `(string|array $roles)`.
- Retour : `array` — Utilisateur autorisé.
- Utilisation : admin.php, annonce.php, annonces.php, beneficiaire.php, carte.php, commandes.php, donneur.php, favoris.php, profil-donneur.php, profil.php, reservations-donneur.php, retrait.php, statistiques.php.
- Fonctions natives : header, str_contains, in_array, http_response_code.
- Dépendances : fs_current_user, fs_json, fs_redirect.

Traitement :

1. Interdire le cache privé
2. Vérifier la session et le rôle relus
3. Rediriger les visiteurs ou refuser par 403.

Exécution : `AuthService::fsRequireRole(...)` à l’emplacement de `fsRequireRole(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsRequireRole(string|array $roles): array {
 header('Cache-Control: no-store, private');
 $user=fs_current_user();
 if(!$user){
  if(str_contains($_SERVER['HTTP_ACCEPT']??'','application/json'))fs_json(['error'=>'Connexion requise.'],401);
  fs_redirect('connexion.php');
 }
 if(!in_array($user['role'],(array)$roles,true)){
  if(str_contains($_SERVER['HTTP_ACCEPT']??'','application/json'))fs_json(['error'=>'Accès réservé au rôle autorisé.'],403);
  http_response_code(403);echo 'Accès réservé au rôle autorisé.';exit;
 }
 return $user;
}
```

## `fsAssertActor`

Vérifier le compte acteur d’une opération métier.

- Origine : `includes/auth.php`.
- Destination : `AuthService::fsAssertActor` dans `app/Services/AuthService.php`.
- Paramètres : `(int $id,string|array $roles)`.
- Retour : `array` — Compte métier actif.
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : in_array.
- Dépendances : fsOne.

Traitement :

1. Relire le compte en base
2. Vérifier le statut actif
3. Comparer le rôle aux rôles autorisés.

Exécution : `AuthService::fsAssertActor(...)` à l’emplacement de `fsAssertActor(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsAssertActor(int $id,string|array $roles): array {
 $u=fsOne('SELECT * FROM fs_users WHERE id=?',[$id]);
 if(!$u||$u['statut']!=='actif'||!in_array($u['role'],(array)$roles,true))throw new DomainException('Compte non autorisé.');
 return $u;
}
```

## `fsPublicError`

Produire une erreur affichable sans secret.

- Origine : `includes/auth.php`.
- Destination : `AuthService::fsPublicError` dans `app/Services/AuthService.php`.
- Paramètres : `(Throwable $e)`.
- Retour : `string` — Message public.
- Utilisation : admin.php, annonce.php, annonces.php, commandes.php, connexion.php, contact.php, inscription.php, offres.php, profil-donneur.php, profil.php, reservations-donneur.php, retrait.php, statistiques.php.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : aucune fonction FoodShare supplémentaire.

Traitement :

1. Reconnaître les erreurs SQL
2. Choisir une explication générique pour les erreurs internes
3. Conserver les messages métier validés.

Exécution : `AuthService::fsPublicError(...)` à l’emplacement de `fsPublicError(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsPublicError(Throwable $e): string {
 return $e instanceof PDOException ? 'La base de données est indisponible ou nécessite php database/install.php. Aucune opération n’est confirmée.' : (($e instanceof DomainException||$e instanceof InvalidArgumentException)?$e->getMessage():'L’opération n’a pas abouti. Réessayez.');
}
```

## `fsNotify`

Créer une notification persistante.

- Origine : `includes/auth.php`.
- Destination : `AuthService::fsNotify` dans `app/Services/AuthService.php`.
- Paramètres : `(int $userId,string $message)`.
- Retour : `void` — Aucun retour.
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : fsExec.

Traitement :

1. Recevoir le destinataire et le message métier
2. Préparer l’insertion
3. Enregistrer la notification.

Exécution : `AuthService::fsNotify(...)` à l’emplacement de `fsNotify(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsNotify(int $userId,string $message): void {fsExec('INSERT INTO notifications(user_id,contenu) VALUES(?,?)',[$userId,$message]);}
```

## `fsValidateImageUpload`

Contrôler une vraie photo téléversée.

- Origine : `includes/listings.php`.
- Destination : `ListingService::fsValidateImageUpload` dans `app/Services/ListingService.php`.
- Paramètres : `(array $file)`.
- Retour : `array` — Fichier temporaire et extension autorisée.
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : is_string, is_uploaded_file, filesize, getimagesize.
- Dépendances : aucune fonction FoodShare supplémentaire.

Traitement :

1. Vérifier erreur, origine HTTP et taille
2. Identifier MIME et dimensions
3. Autoriser JPEG, PNG ou WebP dans les limites.

Exécution : `ListingService::fsValidateImageUpload(...)` à l’emplacement de `fsValidateImageUpload(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsValidateImageUpload(array $file): array {
 if(($file['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_OK)throw new InvalidArgumentException('Téléchargement incomplet (5 Mo maximum par photo).');
 $tmp=$file['tmp_name']??'';
 if(!is_string($tmp)||!is_uploaded_file($tmp)||filesize($tmp)>5*1024*1024)throw new InvalidArgumentException('Fichier image invalide ou trop volumineux.');
 $mime=(new finfo(FILEINFO_MIME_TYPE))->file($tmp);$size=@getimagesize($tmp);
 $extensions=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
 if(!$size||!isset($extensions[$mime])||$size[0]>8000||$size[1]>8000||$size[0]*$size[1]>24000000)throw new InvalidArgumentException('Photo JPEG, PNG ou WebP de 24 mégapixels maximum requise.');
 return ['tmp'=>$tmp,'extension'=>$extensions[$mime]];
}
```

## `fsStoreUpload`

Enregistrer un fichier avec un nom sûr.

- Origine : `includes/listings.php`.
- Destination : `ListingService::fsStoreUpload` dans `app/Services/ListingService.php`.
- Paramètres : `(array $file,bool $private=false)`.
- Retour : `string` — Chemin relatif enregistré en base.
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : is_uploaded_file, filesize, is_dir, mkdir, bin2hex, random_bytes, move_uploaded_file.
- Dépendances : fsValidateImageUpload.

Traitement :

1. Valider photo ou justificatif PDF/image
2. Créer le répertoire adapté et un nom aléatoire
3. Déplacer le téléversement HTTP.

Exécution : `ListingService::fsStoreUpload(...)` à l’emplacement de `fsStoreUpload(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsStoreUpload(array $file,bool $private=false): string {
 if($private){
  if(($file['error']??4)!==UPLOAD_ERR_OK||!is_uploaded_file($file['tmp_name']??'')||filesize($file['tmp_name'])>5*1024*1024)throw new InvalidArgumentException('Justificatif invalide (5 Mo maximum).');
  $mime=(new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
  if($mime==='application/pdf')$valid=['tmp'=>$file['tmp_name'],'extension'=>'pdf'];
  else $valid=fsValidateImageUpload($file);
 }else $valid=fsValidateImageUpload($file);
 $folder=$private?'storage/verification':'uploads/photos';
 if(!is_dir(FOODSHARE_ROOT.'/'.$folder)&&!mkdir(FOODSHARE_ROOT.'/'.$folder,0750,true))throw new RuntimeException('Dossier de stockage indisponible.');
 $relative=$folder.'/'.bin2hex(random_bytes(20)).'.'.$valid['extension'];
 if(!move_uploaded_file($valid['tmp'],FOODSHARE_ROOT.'/'.$relative))throw new RuntimeException('Enregistrement du fichier impossible.');
 return $relative;
}
```

## `fsUploadedPhotos`

Normaliser les fichiers multiples d’une annonce.

- Origine : `includes/listings.php`.
- Destination : `ListingService::fsUploadedPhotos` dans `app/Services/ListingService.php`.
- Paramètres : `(array $files)`.
- Retour : `array` — Liste des téléversements normalisés.
- Utilisation : annonce.php.
- Fonctions natives : count, is_array.
- Dépendances : fsValidateImageUpload.

Traitement :

1. Contrôler le maximum de cinq fichiers
2. Ignorer les champs sans fichier
3. Valider chaque photo avant stockage.

Exécution : `ListingService::fsUploadedPhotos(...)` à l’emplacement de `fsUploadedPhotos(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsUploadedPhotos(array $files): array {
 if(!isset($files['name']))return [];
 $names=(array)$files['name'];if(count($names)>5)throw new InvalidArgumentException('Cinq photos maximum.');
 $result=[];
 foreach($names as $i=>$name){
  $file=[];foreach(['name','tmp_name','error','size','type'] as $k)$file[$k]=is_array($files[$k]??null)?($files[$k][$i]??null):($files[$k]??null);
  if(($file['error']??4)===UPLOAD_ERR_NO_FILE)continue;
  fsValidateImageUpload($file);$result[]=$file;
 }
 return $result;
}
```

## `fsCoordinates`

Valider une paire GPS.

- Origine : `includes/listings.php`.
- Destination : `ListingService::fsCoordinates` dans `app/Services/ListingService.php`.
- Paramètres : `(mixed $lat,mixed $lng,bool $required=false)`.
- Retour : `array` — Paire de nombres ou paire null.
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : filter_var, abs.
- Dépendances : aucune fonction FoodShare supplémentaire.

Traitement :

1. Accepter une paire vide si facultative
2. Convertir les deux valeurs numériques
3. Contrôler latitude et longitude.

Exécution : `ListingService::fsCoordinates(...)` à l’emplacement de `fsCoordinates(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsCoordinates(mixed $lat,mixed $lng,bool $required=false): array {
 if(($lat===''||$lat===null)&&($lng===''||$lng===null)&&!$required)return [null,null];
 $a=filter_var($lat,FILTER_VALIDATE_FLOAT);$b=filter_var($lng,FILTER_VALIDATE_FLOAT);
 if($a===false||$b===false||abs($a)>90||abs($b)>180)throw new InvalidArgumentException('Coordonnées GPS invalides.');
 return [(float)$a,(float)$b];
}
```

## `fsSaveDonorLocation`

Enregistrer le GPS d’un donneur.

- Origine : `includes/listings.php`.
- Destination : `ListingService::fsSaveDonorLocation` dans `app/Services/ListingService.php`.
- Paramètres : `(int $userId,mixed $lat,mixed $lng)`.
- Retour : `void` — Aucun retour.
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : fsAssertActor, fsCoordinates, fsExec.

Traitement :

1. Vérifier le rôle et le statut
2. Contrôler la paire GPS
3. Mettre à jour le profil du seul donneur.

Exécution : `ListingService::fsSaveDonorLocation(...)` à l’emplacement de `fsSaveDonorLocation(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsSaveDonorLocation(int $userId,mixed $lat,mixed $lng): void {
 fsAssertActor($userId,'offreur');[$lat,$lng]=fsCoordinates($lat,$lng);
 fsExec('UPDATE business_profiles SET latitude=?,longitude=? WHERE user_id=?',[$lat,$lng,$userId]);
}
```

## `fsCreateDonorProfile`

Créer ou modifier le profil du donneur.

- Origine : `includes/listings.php`.
- Destination : `ListingService::fsCreateDonorProfile` dans `app/Services/ListingService.php`.
- Paramètres : `(int $userId,array $data,array $files=[])`.
- Retour : `void` — Aucun retour.
- Utilisation : profil-donneur.php.
- Fonctions natives : in_array, preg_match.
- Dépendances : fsAssertActor, fsOne, fsTextInput, fsCoordinates, fsStoreUpload, fsTransaction, fsExec, fsSaveDonorLocation.

Traitement :

1. Valider activité, contact et localisation
2. Stocker photo et justificatif si présents
3. Enregistrer le profil et réinitialiser la vérification professionnelle.

Exécution : `ListingService::fsCreateDonorProfile(...)` à l’emplacement de `fsCreateDonorProfile(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsCreateDonorProfile(int $userId,array $data,array $files=[]): void {
 $user=fsAssertActor($userId,'offreur');$old=fsOne('SELECT * FROM fs_donor_profiles WHERE user_id=?',[$userId]);
 $name=fsTextInput($data,'nom_public',150);$type=fsTextInput($data,'etablissement',40);
 $allowed=$user['type_offreur']==='particulier'?['particulier']:['restaurant','boulangerie','commerce','association','autre'];
 if(!in_array($type,$allowed,true))throw new InvalidArgumentException('Type d’établissement incompatible avec votre compte.');
 $desc=fsTextInput($data,'description',5000);$city=fsTextInput($data,'ville',100);
 $address=fsTextInput($data,'adresse',255);$phone=fsTextInput($data,'telephone',30);
 if(!preg_match('/^[+0-9(). -]{6,30}$/',$phone))throw new InvalidArgumentException('Téléphone invalide.');
 [$lat,$lng]=fsCoordinates($data['latitude']??null,$data['longitude']??null);
 $identifier=fsTextInput($data,'identifiant_pro',100,$user['type_offreur']!=='particulier');
 $photo=$old['photo']??null;$proof=$old['justificatif']??null;
 if(($files['photo']['error']??4)!==4)$photo=fsStoreUpload($files['photo']);
 if(($files['justificatif']['error']??4)!==4)$proof=fsStoreUpload($files['justificatif'],true);
 if($user['type_offreur']!=='particulier'&&!$proof)throw new InvalidArgumentException('Un justificatif professionnel est nécessaire.');
 $status=$user['type_offreur']==='particulier'?'sans_objet':'en_attente';
 fsTransaction(function()use($userId,$name,$type,$desc,$photo,$city,$address,$phone,$identifier,$proof,$status,$lat,$lng): void {
  fsExec('INSERT INTO business_profiles(user_id,nom_commerce,type_commerce,description,photo,ville,adresse,telephone,siret,justificatif_path,statut_validation) VALUES(?,?,?,?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE nom_commerce=VALUES(nom_commerce),type_commerce=VALUES(type_commerce),description=VALUES(description),photo=VALUES(photo),ville=VALUES(ville),adresse=VALUES(adresse),telephone=VALUES(telephone),siret=VALUES(siret),justificatif_path=VALUES(justificatif_path),statut_validation=VALUES(statut_validation),date_validation=NULL,motif=NULL',[$userId,$name,$type,$desc,$photo,$city,$address,$phone,$identifier,$proof,'en_attente']);
  fsSaveDonorLocation($userId,$lat,$lng);
  fsExec('UPDATE users SET ville=?,telephone=? WHERE id=?',[$city,$phone,$userId]);
 });
}
```

## `fsCanPublish`

Vérifier le droit de publier.

- Origine : `includes/listings.php`.
- Destination : `ListingService::fsCanPublish` dans `app/Services/ListingService.php`.
- Paramètres : `(int $userId)`.
- Retour : `array` — Profil donneur autorisé.
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : fsAssertActor, fsOne.

Traitement :

1. Relire le compte actif
2. Exiger un profil configuré
3. Exiger une validation réelle pour les professionnels.

Exécution : `ListingService::fsCanPublish(...)` à l’emplacement de `fsCanPublish(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsCanPublish(int $userId): array {
 $u=fsAssertActor($userId,'offreur');$p=fsOne('SELECT * FROM fs_donor_profiles WHERE user_id=?',[$userId]);
 if(!$p)throw new DomainException('Configurez votre profil donneur.');
 if($u['type_offreur']!=='particulier'&&$p['verification']!=='verifie')throw new DomainException('La validation professionnelle est requise avant publication.');
 return $p;
}
```

## `fsDate`

Normaliser une date et heure de formulaire.

- Origine : `includes/listings.php`.
- Destination : `ListingService::fsDate` dans `app/Services/ListingService.php`.
- Paramètres : `(string $value)`.
- Retour : `string` — Date au format Y-m-d H:i:s.
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : str_replace, trim, substr.
- Dépendances : aucune fonction FoodShare supplémentaire.

Traitement :

1. Convertir le séparateur datetime-local
2. Analyser strictement le calendrier
3. Renvoyer un horodatage SQL.

Exécution : `ListingService::fsDate(...)` à l’emplacement de `fsDate(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsDate(string $value): string {
 $value=str_replace('T',' ',trim($value));
 $d=DateTimeImmutable::createFromFormat('!Y-m-d H:i',substr($value,0,16));$errors=DateTimeImmutable::getLastErrors();
 if(!$d||($errors&&($errors['warning_count']||$errors['error_count']))||$d->format('Y-m-d H:i')!==substr($value,0,16))throw new InvalidArgumentException('Date ou heure invalide.');
 return $d->format('Y-m-d H:i:s');
}
```

## `fsValidateListingData`

Valider tous les champs d’une annonce.

- Origine : `includes/listings.php`.
- Destination : `ListingService::fsValidateListingData` dans `app/Services/ListingService.php`.
- Paramètres : `(array $data)`.
- Retour : `array` — Tableau de valeurs métier normalisées.
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : filter_var, in_array, strtotime, time, is_scalar, preg_match, number_format, getenv, is_array, count, array_values, array_unique, array_map.
- Dépendances : fsTextInput, fsOne, fsDate.

Traitement :

1. Valider textes, catégorie, quantité et unité
2. Contrôler dates, retrait et conformité
3. Contrôler gratuité, plafond et allergènes.

Exécution : `ListingService::fsValidateListingData(...)` à l’emplacement de `fsValidateListingData(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsValidateListingData(array $data): array {
 $v=[];
 foreach(['titre'=>190,'description'=>5000,'adresse'=>255,'conservation'=>3000,'instructions'=>3000] as $k=>$max)$v[$k]=fsTextInput($data,$k,$max);
 $v['regime']=fsTextInput($data,'regime',100,false);
 $v['categorie_id']=filter_var($data['categorie_id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
 $v['quantite_totale']=filter_var($data['quantite_totale']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>999999]]);
 if(!$v['categorie_id']||!fsOne('SELECT id FROM categories WHERE id=?',[$v['categorie_id']])||!$v['quantite_totale'])throw new InvalidArgumentException('Catégorie ou quantité invalide.');
 $v['unite']=$data['unite']??'';
 if(!in_array($v['unite'],['portions','kg','pieces'],true))throw new InvalidArgumentException('Unité invalide.');
 $max=$data['max_reservations']??'';$v['max_reservations']=($max===''||$max===null)?null:filter_var($max,FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>100000]]);
 if($v['max_reservations']===false)throw new InvalidArgumentException('Nombre maximal de réservations invalide.');
 foreach(['date_limite','disponible_debut','disponible_fin','retrait_debut','retrait_fin'] as $key)$v[$key]=fsDate(fsTextInput($data,$key,25));
 $prep=fsTextInput($data,'date_preparation',10);
 $date=DateTimeImmutable::createFromFormat('!Y-m-d',$prep);
 if(!$date||$date->format('Y-m-d')!==$prep||$prep>date('Y-m-d')||$prep>substr($v['date_limite'],0,10))throw new InvalidArgumentException('Date de préparation invalide.');
 $v['date_preparation']=$prep;
 if(strtotime($v['date_limite'])<=time()||strtotime($v['retrait_fin'])<=time()||$v['retrait_debut']>=$v['retrait_fin']||$v['disponible_debut']>=$v['disponible_fin']||$v['retrait_debut']<$v['disponible_debut']||$v['retrait_fin']>$v['disponible_fin']||$v['disponible_fin']>$v['date_limite'])
 throw new InvalidArgumentException('Les dates doivent respecter disponibilité, créneau de retrait et date limite.');
 if(($data['conformite']??'')!=='1')throw new InvalidArgumentException('Certifiez la conformité alimentaire.');
 $v['conformite']=1;$v['validation_manuelle']=($data['validation_manuelle']??'')==='1'?1:0;
 $price=$data['prix']??'0';
 if(!is_scalar($price)||!preg_match('/^\d{1,5}(\.\d{1,2})?$/',(string)$price))throw new InvalidArgumentException('Prix invalide.');
 $v['prix']=number_format((float)$price,2,'.','');
 if((float)$v['prix']>0&&getenv('FOODSHARE_ALLOW_PAID')!=='1')throw new InvalidArgumentException('FoodShare autorise uniquement les dons gratuits.');
 $v['type_offre']=(float)$v['prix']>0?'offre_payante_sur_place':'don_gratuit';
 $v['statut']=($data['statut']??'active')==='brouillon'?'brouillon':'active';
 $ids=$data['allergens']??[];
 if(!is_array($ids)||count($ids)>14)throw new InvalidArgumentException('Allergènes invalides.');
 $v['allergens']=array_values(array_unique(array_map('intval',$ids)));
 foreach($v['allergens'] as $id)if(!fsOne('SELECT id FROM allergens WHERE id=?',[$id]))throw new InvalidArgumentException('Allergène inconnu.');
 return $v;
}
```

## `fsWriteListing`

Écrire une annonce en respectant stock et propriété.

- Origine : `includes/listings.php`.
- Destination : `ListingService::fsWriteListing` dans `app/Services/ListingService.php`.
- Paramètres : `(?int $listingId,int $userId,array $data,array $photos=[])`.
- Retour : `int` — Identifiant de l’annonce commune.
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : count, COUNT, array_map, array_column, sort, date, implode, array_keys, array_values, array_fill.
- Dépendances : fsOne, fsAssertActor, fsValidateListingData, fsCanPublish, fsStoreUpload, fsTransaction, fsRows, fsNativeListingColumns, fsExec, fsDb.

Traitement :

1. Valider le profil, les champs et photos
2. Verrouiller l’annonce et vérifier les réservations existantes
3. Insérer ou modifier puis associer photos et allergènes.

Exécution : `ListingService::fsWriteListing(...)` à l’emplacement de `fsWriteListing(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsWriteListing(?int $listingId,int $userId,array $data,array $photos=[]): int {
 $profile=fsOne('SELECT * FROM fs_donor_profiles WHERE user_id=?',[$userId]);fsAssertActor($userId,'offreur');
 if(!$profile)throw new DomainException('Configurez votre profil donneur.');
 $v=fsValidateListingData($data);if($v['statut']==='active')fsCanPublish($userId);
 if(count($photos)>5)throw new InvalidArgumentException('Cinq photos maximum.');
 $paths=[];foreach($photos as $file)$paths[]=fsStoreUpload($file);
 return fsTransaction(function()use($listingId,$userId,$v,$profile,$paths): int {
  $old=$listingId?fsOne('SELECT * FROM fs_offres WHERE id=? AND offreur_id=? FOR UPDATE',[$listingId,$userId]):null;
  if($listingId&&!$old)throw new DomainException('Annonce introuvable ou non autorisée.');
  $count=$listingId?fsOne("SELECT COUNT(*) n,COALESCE(SUM(quantite),0) q FROM fs_commandes WHERE offre_id=? AND statut IN ('en_attente','confirmee','recuperee')",[$listingId]):['n'=>0,'q'=>0];
  if((int)$count['n']>0){
   foreach(['quantite_totale','unite','categorie_id','max_reservations','prix','date_limite','retrait_debut','retrait_fin','adresse','statut','validation_manuelle'] as $k)
    if((string)$v[$k]!== (string)$old[$k])throw new DomainException('Des réservations existent : les champs de stock, de retrait et de publication sont verrouillés.');
  }
  if((int)$count['n']>0){
   foreach(['date_preparation','regime','conservation'] as $key)if((string)$v[$key]!== (string)$old[$key])throw new DomainException('Les informations alimentaires sont verrouillées pour les réservations existantes.');
   $previous=array_map('intval',array_column(fsRows('SELECT allergen_id FROM fs_listing_allergens WHERE offre_id=?',[$listingId]),'allergen_id'));
   $next=$v['allergens'];sort($previous);sort($next);
   if($previous!==$next)throw new DomainException('Les allergènes sont verrouillés pour les réservations existantes.');
  }
  $columns=$v;unset($columns['allergens']);
  $columns['quantite_disponible']=$v['quantite_totale']-(int)$count['q'];
  if($columns['quantite_disponible']<0)throw new DomainException('Quantité insuffisante pour les réservations existantes.');
  $columns+=['offreur_id'=>$userId,'ville'=>$profile['ville'],'code_postal'=>'','latitude'=>$profile['latitude'],'longitude'=>$profile['longitude'],
   'date_disponibilite'=>substr($v['retrait_debut'],0,10),'heure_debut'=>substr($v['retrait_debut'],11),'heure_fin'=>substr($v['retrait_fin'],11),
   'image'=>$paths[0]??($old['image']??'assets/images/illustrations/community.svg')];
  if(!$old)$columns['published_at']=$v['statut']==='active'?date('Y-m-d H:i:s'):null;
  elseif(!$old['published_at']&&$v['statut']==='active')$columns['published_at']=date('Y-m-d H:i:s');
  $columns=fsNativeListingColumns($columns);
  if($old){
   $sets=implode(',',array_map(static fn($k)=>"$k=?",array_keys($columns)));
   fsExec("UPDATE listings SET $sets WHERE id=? AND donor_id=?",[...array_values($columns),$listingId,$userId]);$id=$listingId;
  }else{
   $keys=implode(',',array_keys($columns));$marks=implode(',',array_fill(0,count($columns),'?'));
   fsExec("INSERT INTO listings($keys) VALUES($marks)",array_values($columns));$id=(int)fsDb()->lastInsertId();
  }
  fsExec('DELETE FROM listing_allergens WHERE listing_id=?',[$id]);
  foreach($v['allergens'] as $allergen)fsExec('INSERT INTO listing_allergens(listing_id,allergen_id) VALUES(?,?)',[$id,$allergen]);
  if($paths){
   fsExec('DELETE FROM listing_photos WHERE listing_id=?',[$id]);
   foreach($paths as $i=>$path)fsExec('INSERT INTO listing_photos(listing_id,chemin,ordre) VALUES(?,?,?)',[$id,$path,$i]);
  }
  return $id;
 });
}
```

## `fsCreateListing`

Publier ou enregistrer le brouillon d’un donneur.

- Origine : `includes/listings.php`.
- Destination : `ListingService::fsCreateListing` dans `app/Services/ListingService.php`.
- Paramètres : `(int $userId,array $data,array $photos=[])`.
- Retour : `int` — Identifiant de nouvelle annonce.
- Utilisation : annonce.php.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : fsWriteListing.

Traitement :

1. Recevoir le donneur authentifié
2. Appeler fsWriteListing sans identifiant
3. Renvoyer l’identifiant créé.

Exécution : `ListingService::fsCreateListing(...)` à l’emplacement de `fsCreateListing(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsCreateListing(int $userId,array $data,array $photos=[]): int {return fsWriteListing(null,$userId,$data,$photos);}
```

## `fsUpdateListing`

Modifier une annonce appartenant au donneur.

- Origine : `includes/listings.php`.
- Destination : `ListingService::fsUpdateListing` dans `app/Services/ListingService.php`.
- Paramètres : `(int $id,int $userId,array $data,array $photos=[])`.
- Retour : `int` — Identifiant de l’annonce modifiée.
- Utilisation : annonce.php.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : fsWriteListing.

Traitement :

1. Recevoir l’identifiant et le propriétaire
2. Appeler fsWriteListing en modification
3. Renvoyer le même identifiant.

Exécution : `ListingService::fsUpdateListing(...)` à l’emplacement de `fsUpdateListing(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsUpdateListing(int $id,int $userId,array $data,array $photos=[]): int {return fsWriteListing($id,$userId,$data,$photos);}
```

## `fsListingStatus`

Annuler ou republier une annonce.

- Origine : `includes/listings.php`.
- Destination : `ListingService::fsListingStatus` dans `app/Services/ListingService.php`.
- Paramètres : `(int $id,int $userId,string $action)`.
- Retour : `void` — Aucun retour.
- Utilisation : annonces.php.
- Fonctions natives : strtotime, time.
- Dépendances : fsAssertActor, fsTransaction, fsOne, fsExec, fsCanPublish.

Traitement :

1. Verrouiller l’annonce du propriétaire
2. Refuser des réservations encore actives
3. Annuler ou revérifier publication, dates et stock.

Exécution : `ListingService::fsListingStatus(...)` à l’emplacement de `fsListingStatus(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsListingStatus(int $id,int $userId,string $action): void {
 fsAssertActor($userId,'offreur');
 fsTransaction(function()use($id,$userId,$action): void {
  $o=fsOne('SELECT * FROM fs_offres WHERE id=? AND offreur_id=? FOR UPDATE',[$id,$userId]);
  if(!$o)throw new DomainException('Annonce non autorisée.');
  if(fsOne("SELECT id FROM fs_commandes WHERE offre_id=? AND statut IN ('en_attente','confirmee') LIMIT 1",[$id]))throw new DomainException('Traitez les réservations actives avant d’annuler.');
  if($action==='annuler')fsExec("UPDATE listings SET statut='annulee' WHERE id=?",[$id]);
  elseif($action==='republier'){
   fsCanPublish($userId);
   if(strtotime($o['date_limite']??'')<=time()||strtotime($o['retrait_fin']??'')<=time()||(int)$o['quantite_disponible']<=0||!$o['conformite'])throw new DomainException('Modifiez les dates, le stock et la conformité avant de republier.');
   fsExec("UPDATE listings SET statut='publiee',published_at=COALESCE(published_at,NOW()) WHERE id=?",[$id]);
  }else throw new InvalidArgumentException('Action inconnue.');
 });
}
```

## `fsCalculateDistance`

Calculer la distance Haversine en kilomètres.

- Origine : `includes/listings.php`.
- Destination : `ListingService::fsCalculateDistance` dans `app/Services/ListingService.php`.
- Paramètres : `(float $lat1,float $lng1,float $lat2,float $lng2)`.
- Retour : `float` — Distance en kilomètres.
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : sin, deg2rad, cos, atan2, sqrt, min, max.
- Dépendances : fsCoordinates.

Traitement :

1. Valider les deux positions
2. Convertir les angles en radians
3. Calculer puis retourner la distance sphérique.

Exécution : `ListingService::fsCalculateDistance(...)` à l’emplacement de `fsCalculateDistance(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsCalculateDistance(float $lat1,float $lng1,float $lat2,float $lng2): float {
 fsCoordinates($lat1,$lng1,true);fsCoordinates($lat2,$lng2,true);
 $a=sin(deg2rad($lat2-$lat1)/2)**2+cos(deg2rad($lat1))*cos(deg2rad($lat2))*sin(deg2rad($lng2-$lng1)/2)**2;
 return 6371*2*atan2(sqrt(min(1,$a)),sqrt(max(0,1-$a)));
}
```

## `fsPublicListingWhere`

Centraliser les conditions de visibilité publique.

- Origine : `includes/listings.php`.
- Destination : `ListingService::fsPublicListingWhere` dans `app/Services/ListingService.php`.
- Paramètres : `()`.
- Retour : `string` — Fragment SQL provenant du code.
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : getenv.
- Dépendances : aucune fonction FoodShare supplémentaire.

Traitement :

1. Exiger publication, stock et conformité
2. Vérifier toutes les échéances et le donneur
3. Appliquer la gratuité par défaut.

Exécution : `ListingService::fsPublicListingWhere(...)` à l’emplacement de `fsPublicListingWhere(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsPublicListingWhere(): string {
 return "o.statut='active' AND o.quantite_disponible>0 AND o.conformite=1 AND o.disponible_debut<=NOW() AND o.disponible_fin>NOW() AND o.date_limite>NOW() AND o.retrait_fin>NOW() AND u.statut='actif' AND u.role='offreur' AND (u.type_offreur='particulier' OR p.verification='verifie')".
 (getenv('FOODSHARE_ALLOW_PAID')==='1'?'':" AND o.prix=0 AND o.type_offre='don_gratuit'");
}
```

## `fsListingPayload`

Construire les données publiques d’une annonce.

- Origine : `includes/listings.php`.
- Destination : `ListingService::fsListingPayload` dans `app/Services/ListingService.php`.
- Paramètres : `(array $o)`.
- Retour : `array` — Tableau public pour cartes et JSON.
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : aucune fonction FoodShare supplémentaire.

Traitement :

1. Convertir les types et horaires
2. Ajouter donneur public et réputation réelle
3. Supprimer le GPS des particuliers et toutes les adresses exactes.

Exécution : `ListingService::fsListingPayload(...)` à l’emplacement de `fsListingPayload(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsListingPayload(array $o): array {
 return ['id'=>(int)$o['id'],'title'=>$o['titre'],'description'=>$o['description'],'category'=>$o['category'],'category_slug'=>$o['category_slug'],
 'image'=>$o['image'],'price'=>(float)$o['prix'],'quantity'=>(int)$o['quantite_disponible'],'unit'=>$o['unite'],
 'city'=>$o['ville'],'postal_code'=>$o['code_postal'],'date'=>substr($o['retrait_debut'],0,10),
 'start_time'=>substr($o['retrait_debut'],11,5),'end_time'=>substr($o['retrait_fin'],11,5),
 'provider_type'=>$o['type_offreur'],'provider'=>$o['nom_public'],'verified'=>$o['verification']==='verifie',
 'latitude'=>$o['type_offreur']==='particulier'?null:($o['latitude']===null?null:(float)$o['latitude']),
 'longitude'=>$o['type_offreur']==='particulier'?null:($o['longitude']===null?null:(float)$o['longitude']),
 'rating'=>$o['rating']===null?null:(float)$o['rating'],'reviews'=>(int)$o['review_count'],'created_at'=>$o['published_at']??$o['created_at'],
 'allergens'=>$o['allergens']??'','conservation'=>$o['conservation'],'regime'=>$o['regime'],'is_demo'=>(bool)$o['is_demo']];
}
```

## `fsGetAvailableListings`

Rechercher un catalogue SQL paginé.

- Origine : `includes/listings.php`.
- Destination : `ListingService::fsGetAvailableListings` dans `app/Services/ListingService.php`.
- Paramètres : `(array $filters=[],int $page=1,int $limit=6)`.
- Retour : `array` — Offres, total, page et nombre de pages.
- Utilisation : beneficiaire.php, offres.php.
- Fonctions natives : max, min, preg_split, trim, is_string, in_array, array_key_exists, array_values, array_filter, array_map, implode, array_fill, count, array_intersect, DATE, DATE_ADD, COUNT, ceil, ASIN, SQRT, POW, SIN, COS.
- Dépendances : fsPublicListingWhere, fsOne, fsCoordinates, fsRows.

Traitement :

1. Construire les filtres autorisés et le comptage
2. Choisir un tri en liste blanche
3. Limiter la requête et sérialiser les offres publiques.

Exécution : `ListingService::fsGetAvailableListings(...)` à l’emplacement de `fsGetAvailableListings(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsGetAvailableListings(array $filters=[],int $page=1,int $limit=6): array {
 $limit=max(1,min(24,$limit));$page=max(1,$page);$where=fsPublicListingWhere();$args=[];
 foreach(preg_split('/\s+/u',trim(is_string($filters['q']??null)?$filters['q']:''),-1,PREG_SPLIT_NO_EMPTY)?:[] as $word){$where.=" AND CONCAT_WS(' ',o.titre,o.description,c.nom,o.ville,o.code_postal) LIKE ?";$args[]='%'.$word.'%';}
 foreach(['location'=>"CONCAT_WS(' ',o.ville,o.code_postal)",'location2'=>"CONCAT_WS(' ',o.ville,o.code_postal)",'category'=>'c.slug'] as $k=>$column){
  $value=$filters[$k]??'';if(is_string($value)&&$value!==''&&!in_array($value,['all','toutes'],true)){$where.=" AND $column LIKE ?";$args[]=$k==='category'?$value:'%'.$value.'%';}
 }
 if(array_key_exists('ids',$filters)){
  $ids=array_values(array_filter(array_map('intval',(array)$filters['ids']),static fn($n)=>$n>0));
  if(!$ids)$where.=' AND 1=0';else{$where.=' AND o.id IN ('.implode(',',array_fill(0,count($ids),'?')).')';$args=[...$args,...$ids];}
 }
 if(!empty($filters['donor'])){$where.=' AND o.offreur_id=?';$args[]=(int)$filters['donor'];}
 $provider=array_values(array_intersect((array)($filters['provider']??[]),['commerce','association','particulier']));
 if($provider){$where.=' AND u.type_offreur IN ('.implode(',',array_fill(0,count($provider),'?')).')';$args=[...$args,...$provider];}
 $availability=[];foreach((array)($filters['availability']??[]) as $v){
  if($v==='today')$availability[]='DATE(o.retrait_debut)=CURRENT_DATE';
  if($v==='tomorrow')$availability[]='DATE(o.retrait_debut)=CURRENT_DATE+INTERVAL 1 DAY';
  if($v==='week')$availability[]='DATE(o.retrait_debut) BETWEEN CURRENT_DATE AND DATE_ADD(CURRENT_DATE,INTERVAL (6-WEEKDAY(CURRENT_DATE)) DAY)';
 }
 if($availability)$where.=' AND ('.implode(' OR ',$availability).')';
 if(!empty($filters['favorite_user'])){$where.=' AND EXISTS(SELECT 1 FROM fs_favoris f WHERE f.offre_id=o.id AND f.user_id=?)';$args[]=(int)$filters['favorite_user'];}
 $from=' FROM fs_offres o JOIN fs_users u ON u.id=o.offreur_id JOIN fs_donor_profiles p ON p.user_id=u.id JOIN categories c ON c.id=o.categorie_id';
 $total=(int)(fsOne("SELECT COUNT(*) n $from WHERE $where",$args)['n']);
 $pages=max(1,(int)ceil($total/$limit));$page=min($page,$pages);$offset=($page-1)*$limit;
 $order=match($filters['sort']??'newest'){'oldest'=>'o.published_at ASC,o.id ASC','availability'=>'o.quantite_disponible DESC,o.id DESC','rating'=>'rating DESC,review_count DESC,o.id DESC','popular'=>'reservation_count DESC,o.id DESC','price_asc'=>'o.prix ASC,o.id DESC','price_desc'=>'o.prix DESC,o.id DESC',default=>'o.published_at DESC,o.id DESC'};
 if(($filters['sort']??'')==='distance'){
  [$lat,$lng]=fsCoordinates($filters['lat']??null,$filters['lng']??null,true);
  $distance="CASE WHEN u.type_offreur='particulier' OR o.latitude IS NULL THEN 1e10 ELSE 6371*2*ASIN(SQRT(LEAST(1,POW(SIN(RADIANS(o.latitude-?)/2),2)+COS(RADIANS(?))*COS(RADIANS(o.latitude))*POW(SIN(RADIANS(o.longitude-?)/2),2)))) END";
  $order="$distance ASC,o.id DESC";$args=[...$args,$lat,$lat,$lng];
 }
 $select="SELECT o.*,c.nom category,c.slug category_slug,u.type_offreur,u.is_demo,p.nom_public,p.verification,
 (SELECT AVG(note) FROM fs_reviews WHERE donor_id=u.id) rating,(SELECT COUNT(*) FROM fs_reviews WHERE donor_id=u.id) review_count,
 (SELECT COUNT(*) FROM fs_commandes WHERE offre_id=o.id AND statut IN ('en_attente','confirmee','recuperee')) reservation_count,
 (SELECT GROUP_CONCAT(a.nom SEPARATOR ', ') FROM fs_listing_allergens la JOIN allergens a ON a.id=la.allergen_id WHERE la.offre_id=o.id) allergens";
 $rows=fsRows("$select $from WHERE $where ORDER BY $order LIMIT $limit OFFSET $offset",$args);
 return ['offers'=>array_map('fsListingPayload',$rows),'total'=>$total,'page'=>$page,'pages'=>$pages,'demo'=>false];
}
```

## `fsGetNearbyDonors`

Rechercher les donneurs FoodShare pertinents.

- Origine : `includes/listings.php`.
- Destination : `ListingService::fsGetNearbyDonors` dans `app/Services/ListingService.php`.
- Paramètres : `(?float $lat,?float $lng,float $radius=5,string $city='')`.
- Retour : `array` — Donneurs publics avec liens et distances éventuelles.
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : in_array, trim, COUNT, round, usort.
- Dépendances : fsCoordinates, fsPublicListingWhere, fsRows, fsCalculateDistance, fs_url.

Traitement :

1. Vérifier position ou ville et rayon
2. Sélectionner les donneurs avec offres disponibles
3. Calculer les distances autorisées et trier.

Exécution : `ListingService::fsGetNearbyDonors(...)` à l’emplacement de `fsGetNearbyDonors(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsGetNearbyDonors(?float $lat,?float $lng,float $radius=5,string $city=''): array {
 if(!in_array($radius,[1.0,3.0,5.0,10.0,25.0],true))throw new InvalidArgumentException('Rayon invalide.');
 if($lat!==null||$lng!==null)fsCoordinates($lat,$lng,true);
 if($lat===null&&trim($city)==='')throw new InvalidArgumentException('Choisissez une ville ou autorisez votre position.');
 $where=fsPublicListingWhere();$args=[];
 if($city!==''){$where.=' AND o.ville LIKE ?';$args[]='%'.$city.'%';}
 // Aucun GPS de particulier n’est renvoyé, même approximatif : la ville reste le point de recherche.
 $rows=fsRows("SELECT p.user_id,p.nom_public,p.etablissement,p.ville,u.type_offreur,
 CASE WHEN u.type_offreur='particulier' THEN NULL ELSE p.latitude END latitude,
 CASE WHEN u.type_offreur='particulier' THEN NULL ELSE p.longitude END longitude,COUNT(o.id) offres
 FROM fs_offres o JOIN fs_users u ON u.id=o.offreur_id JOIN fs_donor_profiles p ON p.user_id=u.id WHERE $where
 GROUP BY p.user_id,p.nom_public,p.etablissement,p.ville,u.type_offreur,p.latitude,p.longitude LIMIT 200",$args);
 $result=[];
 foreach($rows as $r){
  $r['distance']=null;
  if($lat!==null&&$r['latitude']!==null){$r['distance']=round(fsCalculateDistance($lat,$lng,(float)$r['latitude'],(float)$r['longitude']),2);if($r['distance']>$radius)continue;}
  elseif($lat!==null&&$city==='')continue;
  $r['url']=fs_url('offres.php?donor='.(int)$r['user_id']);$result[]=$r;
 }
 usort($result,static fn($a,$b)=>($a['distance']??PHP_FLOAT_MAX)<=>($b['distance']??PHP_FLOAT_MAX));return $result;
}
```

## `fsRecordView`

Enregistrer une consultation dédupliquée.

- Origine : `includes/listings.php`.
- Destination : `ListingService::fsRecordView` dans `app/Services/ListingService.php`.
- Paramètres : `(int $id)`.
- Retour : `void` — Aucun retour.
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : bin2hex, random_bytes, hash.
- Dépendances : fsOne, fsPublicListingWhere, fs_current_user, fsExec.

Traitement :

1. Vérifier la visibilité de l’offre
2. Ignorer le propriétaire et hacher une clé de session aléatoire
3. Insérer une seule vue par annonce et jour.

Exécution : `ListingService::fsRecordView(...)` à l’emplacement de `fsRecordView(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsRecordView(int $id): void {
 $o=fsOne('SELECT o.id,o.offreur_id FROM fs_offres o JOIN fs_users u ON u.id=o.offreur_id JOIN fs_donor_profiles p ON p.user_id=u.id WHERE o.id=? AND '.fsPublicListingWhere(),[$id]);
 if(!$o)return;
 $user=fs_current_user();if($user&&(int)$user['id']===(int)$o['offreur_id'])return;
 $_SESSION['view_key']??=bin2hex(random_bytes(32));$key=hash('sha256',$_SESSION['view_key']);
 fsExec('INSERT IGNORE INTO listing_views(listing_id,viewer_key),jour,beneficiaire) VALUES(?,?,CURRENT_DATE,?)',[$id,$key,$user&&$user['role']==='beneficiaire'?1:0]);
}
```

## `fsGetFavoriteListings`

Lire les favoris d’un bénéficiaire avec disponibilité.

- Origine : `includes/listings.php`.
- Destination : `ListingService::fsGetFavoriteListings` dans `app/Services/ListingService.php`.
- Paramètres : `(int $userId,int $limit=12,int $offset=0)`.
- Retour : `array` — Liste des offres sauvegardées.
- Utilisation : beneficiaire.php, favoris.php.
- Fonctions natives : max, min, COUNT, array_map.
- Dépendances : fsAssertActor, fsRows, fsPublicListingWhere, fsListingPayload.

Traitement :

1. Vérifier le rôle
2. Joindre favoris et annonces du compte
3. Renvoyer une page en marquant les offres indisponibles.

Exécution : `ListingService::fsGetFavoriteListings(...)` à l’emplacement de `fsGetFavoriteListings(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsGetFavoriteListings(int $userId,int $limit=12,int $offset=0): array {
 fsAssertActor($userId,'beneficiaire');$limit=max(1,min(24,$limit));$offset=max(0,$offset);
 $rows=fsRows("SELECT o.*,cat.nom category,cat.slug category_slug,u.type_offreur,u.is_demo,
 p.nom_public,p.verification,(SELECT AVG(note) FROM fs_reviews WHERE donor_id=u.id) rating,
 (SELECT COUNT(*) FROM fs_reviews WHERE donor_id=u.id) review_count,(".fsPublicListingWhere().") available
 FROM fs_favoris f JOIN fs_offres o ON o.id=f.offre_id JOIN fs_users u ON u.id=o.offreur_id
 LEFT JOIN fs_donor_profiles p ON p.user_id=u.id JOIN categories cat ON cat.id=o.categorie_id
 WHERE f.user_id=? ORDER BY f.created_at DESC LIMIT $limit OFFSET $offset",[$userId]);
 return array_map(static function($o){$p=fsListingPayload($o);$p['available']=(bool)$o['available'];return $p;},$rows);
}
```

## `fsNativeListingColumns`

Conserver le traitement de la fonction PHP originale dans le service indiqué.

- Origine : `includes/listings.php`.
- Destination : `ListingService::fsNativeListingColumns` dans `app/Services/ListingService.php`.
- Paramètres : `(array $values)`.
- Retour : `array` — même contrat que la fonction source
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : in_array.
- Dépendances : aucune fonction FoodShare supplémentaire.

Traitement :

1. Recevoir les paramètres de la signature originale.
2. Exécuter le traitement conservé dans la méthode Laravel, avec les dépendances indiquées.
3. Renvoyer le résultat ou la même exception métier.

Exécution : `ListingService::fsNativeListingColumns(...)` à l’emplacement de `fsNativeListingColumns(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsNativeListingColumns(array $values): array {
 $map=['offreur_id'=>'donor_id','categorie_id'=>'category_id','quantite_totale'=>'quantite','date_limite'=>'dlc','regime'=>'regimes',
 'latitude'=>'lat','longitude'=>'lng','conservation'=>'conditions_conservation','instructions'=>'instructions_retrait','conformite'=>'certifie_consommable'];
 $derived=['date_disponibilite','heure_debut','heure_fin'];
 $same=['titre','description','quantite_disponible','unite','max_reservations','retrait_debut','retrait_fin','adresse','ville','code_postal','statut',
 'prix','type_offre','image','date_preparation','disponible_debut','disponible_fin','published_at','validation_manuelle'];
 $result=[];
 foreach($values as $key=>$value){
  if(in_array($key,$derived,true))continue;
  if(!isset($map[$key])&&!in_array($key,$same,true))throw new LogicException('Colonne annonce inconnue : '.$key);
  if($key==='statut')$value=match($value){'active'=>'publiee','terminee'=>'retiree',default=>$value};
  if($key==='regime')$value=$value===''?null:json_encode($value,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE);
  $result[$map[$key]??$key]=$value;
 }
 return $result;
}
```

## `fsAddFavorite`

Ajouter un favori sans doublon.

- Origine : `includes/reservations.php`.
- Destination : `ReservationService::fsAddFavorite` dans `app/Services/ReservationService.php`.
- Paramètres : `(int $userId,int $offerId)`.
- Retour : `void` — Aucun retour.
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : fsAssertActor, fsOne, fsExec.

Traitement :

1. Vérifier le compte bénéficiaire
2. Vérifier l’offre
3. Insérer en respectant la clé unique.

Exécution : `ReservationService::fsAddFavorite(...)` à l’emplacement de `fsAddFavorite(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsAddFavorite(int $userId,int $offerId): void {
 fsAssertActor($userId,'beneficiaire');
 if(!fsOne('SELECT id FROM fs_offres WHERE id=?',[$offerId]))throw new DomainException('Offre introuvable.');
 fsExec('INSERT IGNORE INTO favorites(user_id,listing_id) VALUES(?,?)',[$userId,$offerId]);
}
```

## `fsRemoveFavorite`

Retirer un favori du compte.

- Origine : `includes/reservations.php`.
- Destination : `ReservationService::fsRemoveFavorite` dans `app/Services/ReservationService.php`.
- Paramètres : `(int $userId,int $offerId)`.
- Retour : `void` — Aucun retour.
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : fsAssertActor, fsExec.

Traitement :

1. Vérifier le rôle bénéficiaire
2. Limiter la suppression au couple utilisateur/offre
3. Exécuter la suppression préparée.

Exécution : `ReservationService::fsRemoveFavorite(...)` à l’emplacement de `fsRemoveFavorite(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsRemoveFavorite(int $userId,int $offerId): void {
 fsAssertActor($userId,'beneficiaire');fsExec('DELETE FROM favorites WHERE user_id=? AND listing_id=?',[$userId,$offerId]);
}
```

## `fsCheckReservationLimit`

Imposer trois réservations actives maximum.

- Origine : `includes/reservations.php`.
- Destination : `ReservationService::fsCheckReservationLimit` dans `app/Services/ReservationService.php`.
- Paramètres : `(int $userId)`.
- Retour : `void` — Aucun retour si autorisé.
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : COUNT.
- Dépendances : fsOne.

Traitement :

1. Compter demandes et confirmations encore dans leur délai
2. Comparer à trois
3. Refuser si le plafond est atteint.

Exécution : `ReservationService::fsCheckReservationLimit(...)` à l’emplacement de `fsCheckReservationLimit(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsCheckReservationLimit(int $userId): void {
 $n=(int)fsOne("SELECT COUNT(*) n FROM fs_commandes WHERE beneficiaire_id=? AND statut IN ('en_attente','confirmee') AND retrait_fin>NOW()",[$userId])['n'];
 if($n>=3)throw new DomainException('Trois réservations actives maximum. Annulez ou terminez une réservation.');
}
```

## `fsCheckAvailability`

Vérifier une offre avant réservation.

- Origine : `includes/reservations.php`.
- Destination : `ReservationService::fsCheckAvailability` dans `app/Services/ReservationService.php`.
- Paramètres : `(array $offer,int $quantity)`.
- Retour : `void` — Aucun retour si disponible.
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : strtotime, time, getenv, COUNT.
- Dépendances : fsCanPublish, fsOne.

Traitement :

1. Contrôler quantité, état et dates
2. Vérifier stock, gratuité et donneur
3. Contrôler le plafond propre à l’annonce.

Exécution : `ReservationService::fsCheckAvailability(...)` à l’emplacement de `fsCheckAvailability(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsCheckAvailability(array $offer,int $quantity): void {
 if($quantity<1||$quantity>99)throw new InvalidArgumentException('Choisissez une quantité entre 1 et 99.');
 if($offer['statut']!=='active'||!(int)$offer['conformite']||strtotime($offer['date_limite']??'')<=time()||strtotime($offer['retrait_fin']??'')<=time()||strtotime($offer['disponible_fin']??'')<=time()||strtotime($offer['disponible_debut']??'')>time())
 throw new DomainException('Cette offre est indisponible ou expirée.');
 if((int)$offer['quantite_disponible']<$quantity)throw new DomainException('La quantité demandée n’est plus disponible.');
 if((float)$offer['prix']>0&&getenv('FOODSHARE_ALLOW_PAID')!=='1')throw new DomainException('Les offres payantes sont désactivées.');
 fsCanPublish((int)$offer['offreur_id']);
 if($offer['max_reservations']){
  $n=(int)fsOne("SELECT COUNT(*) n FROM fs_commandes WHERE offre_id=? AND statut IN ('en_attente','confirmee','recuperee')",[$offer['id']])['n'];
  if($n>=(int)$offer['max_reservations'])throw new DomainException('Nombre maximal de réservations atteint.');
 }
}
```

## `fsReservationHistory`

Historiser une transition de réservation.

- Origine : `includes/reservations.php`.
- Destination : `ReservationService::fsReservationHistory` dans `app/Services/ReservationService.php`.
- Paramètres : `(int $id,?int $actor,?string $from,string $to,string $reason='')`.
- Retour : `void` — Aucun retour.
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : fsExec.

Traitement :

1. Recevoir réservation, acteur et états
2. Préparer l’événement
3. Insérer le motif et la date.

Exécution : `ReservationService::fsReservationHistory(...)` à l’emplacement de `fsReservationHistory(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsReservationHistory(int $id,?int $actor,?string $from,string $to,string $reason=''): void {
 fsExec('INSERT INTO reservation_history(reservation_id,actor_id,ancien_statut,nouveau_statut,commentaire) VALUES(?,?,?,?,?)',[$id,$actor,$from==='recuperee'?'retiree':$from,$to==='recuperee'?'retiree':$to,$reason]);
}
```

## `fsCreateReservation`

Réserver atomiquement des aliments.

- Origine : `includes/reservations.php`.
- Destination : `ReservationService::fsCreateReservation` dans `app/Services/ReservationService.php`.
- Paramètres : `(int $userId,int $offerId,int $quantity)`.
- Retour : `array` — Identifiant, quantité restante et statut.
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : number_format.
- Dépendances : fsAssertActor, fsTransaction, fsOne, fsCheckReservationLimit, fsCheckAvailability, fsNewPickupCode, fsExec, fsDb, fsReservationHistory, fsNotify.

Traitement :

1. Verrouiller bénéficiaire puis annonce
2. Vérifier limites et disponibilité puis créer un instantané
3. Décrémenter le stock et écrire historique/notification.

Exécution : `ReservationService::fsCreateReservation(...)` à l’emplacement de `fsCreateReservation(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsCreateReservation(int $userId,int $offerId,int $quantity): array {
 fsAssertActor($userId,'beneficiaire');
 return fsTransaction(function()use($userId,$offerId,$quantity): array {
  fsOne('SELECT id FROM fs_users WHERE id=? FOR UPDATE',[$userId]);fsCheckReservationLimit($userId);
  $offer=fsOne('SELECT * FROM fs_offres WHERE id=? FOR UPDATE',[$offerId]);
  if(!$offer)throw new DomainException('Offre introuvable.');
  fsCheckAvailability($offer,$quantity);
  if(fsOne("SELECT id FROM fs_commandes WHERE beneficiaire_id=? AND offre_id=? AND statut IN ('en_attente','confirmee')",[$userId,$offerId]))throw new DomainException('Vous avez déjà une réservation active pour cette offre.');
  $status=$offer['validation_manuelle']?'en_attente':'confirmee';$code=$status==='confirmee'?fsNewPickupCode():null;
  $total=number_format((float)$offer['prix']*$quantity,2,'.','');
  fsExec("INSERT INTO reservations(beneficiary_id,listing_id,quantite,montant_total,statut,mode_paiement,code_retrait,retrait_debut,retrait_fin,adresse_retrait,instructions_retrait,prix_unitaire,unite,creneau,updated_at) VALUES(?,?,?,?,?,'a_la_recuperation',?,?,?,?,?,?,?,?,NOW())",[$userId,$offerId,$quantity,$total,$status,$code,$offer['retrait_debut'],$offer['retrait_fin'],$offer['adresse'],$offer['instructions'],$offer['prix'],$offer['unite'],$offer['retrait_debut'].' / '.$offer['retrait_fin']]);
  $id=(int)fsDb()->lastInsertId();
  if(fsExec('UPDATE listings SET quantite_disponible=quantite_disponible-? WHERE id=? AND quantite_disponible>=?',[$quantity,$offerId,$quantity])!==1)throw new DomainException('Le stock vient de changer.');
  fsReservationHistory($id,$userId,null,$status);
  fsNotify((int)$offer['offreur_id'],'Nouvelle réservation FS-'.$id.' sur '.$offer['titre']);
  return ['commande_id'=>$id,'remaining_quantity'=>(int)$offer['quantite_disponible']-$quantity,'statut'=>$status];
 });
}
```

## `fsLockedReservation`

Verrouiller une réservation dans un ordre commun.

- Origine : `includes/reservations.php`.
- Destination : `ReservationService::fsLockedReservation` dans `app/Services/ReservationService.php`.
- Paramètres : `(int $id)`.
- Retour : `array` — Réservation verrouillée avec propriétaire de l’annonce.
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : fsOne.

Traitement :

1. Trouver les identifiants de rattachement
2. Verrouiller bénéficiaire puis annonce
3. Verrouiller la réservation et relire son état.

Exécution : `ReservationService::fsLockedReservation(...)` à l’emplacement de `fsLockedReservation(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsLockedReservation(int $id): array {
 $base=fsOne('SELECT beneficiaire_id,offre_id FROM fs_commandes WHERE id=?',[$id]);
 if(!$base)throw new DomainException('Réservation introuvable.');
 fsOne('SELECT id FROM fs_users WHERE id=? FOR UPDATE',[$base['beneficiaire_id']]);
 fsOne('SELECT id FROM fs_offres WHERE id=? FOR UPDATE',[$base['offre_id']]);
 $r=fsOne('SELECT c.*,o.offreur_id,o.date_limite,o.statut offre_statut FROM fs_commandes c JOIN fs_offres o ON o.id=c.offre_id WHERE c.id=? FOR UPDATE',[$id]);
 if(!$r)throw new DomainException('Réservation introuvable.');return $r;
}
```

## `fsChangeReservation`

Gérer confirmation, refus, annulation ou absence.

- Origine : `includes/reservations.php`.
- Destination : `ReservationService::fsChangeReservation` dans `app/Services/ReservationService.php`.
- Paramètres : `(int $id,int $actor,string $action,string $reason='')`.
- Retour : `void` — Aucun retour.
- Utilisation : reservations-donneur.php.
- Fonctions natives : trim, mb_strlen, in_array, strtotime, time.
- Dépendances : fsAssertActor, fsTransaction, fsLockedReservation, fsCanPublish, fsExec, fsNewPickupCode, fsReservationHistory, fsNotify.

Traitement :

1. Verrouiller et contrôler l’acteur/propriété
2. Vérifier la transition, le délai et le motif
3. Modifier l’état, rendre le stock si nécessaire et historiser.

Exécution : `ReservationService::fsChangeReservation(...)` à l’emplacement de `fsChangeReservation(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsChangeReservation(int $id,int $actor,string $action,string $reason=''): void {
 $u=fsAssertActor($actor,['beneficiaire','offreur']);
 fsTransaction(function()use($id,$actor,$action,$reason,$u): void {
  $r=fsLockedReservation($id);$from=$r['statut'];$reason=trim($reason);
  if(mb_strlen($reason)>500)throw new InvalidArgumentException('Motif : 500 caractères maximum.');
  $donor=$u['role']==='offreur'&&(int)$r['offreur_id']===$actor;
  $beneficiary=$u['role']==='beneficiaire'&&(int)$r['beneficiaire_id']===$actor;
  $restore=false;
  if($action==='annuler'&&$beneficiary){
   if(!in_array($from,['en_attente','confirmee'],true)||strtotime($r['retrait_debut'])<=time())throw new DomainException('L’annulation est autorisée uniquement avant le début du retrait.');
   $to='annulee';$restore=true;
  }elseif($action==='refuser'&&$donor){
   if($from!=='en_attente'||$reason==='')throw new DomainException('Seule une demande en attente peut être refusée, avec un motif.');
   $to='refusee';$restore=true;
  }elseif($action==='confirmer'&&$donor){
   fsCanPublish($actor);
   if($from!=='en_attente'||strtotime($r['retrait_fin'])<=time()||strtotime($r['date_limite'])<=time()||$r['offre_statut']!=='active')throw new DomainException('Cette demande ne peut plus être confirmée.');
   $to='confirmee';fsExec('UPDATE reservations SET code_retrait=? WHERE id=?',[fsNewPickupCode(),$id]);
  }elseif($action==='absence'&&$donor){
   if(!in_array($from,['confirmee','expiree'],true)||strtotime($r['retrait_fin'])>=time()||$reason==='')throw new DomainException('Déclarez une absence seulement après la fin du créneau, avec justification.');
   $to='absence';$restore=$from==='confirmee';
  }else throw new DomainException('Action non autorisée pour cette réservation.');
  if($restore)fsExec('UPDATE listings SET quantite_disponible=LEAST(quantite,quantite_disponible+?) WHERE id=?',[$r['quantite'],$r['offre_id']]);
  fsExec('UPDATE reservations SET statut=?,updated_at=NOW() WHERE id=?',[$to,$id]);
  fsReservationHistory($id,$actor,$from,$to,$reason);
  fsNotify($donor?(int)$r['beneficiaire_id']:(int)$r['offreur_id'],'Réservation FS-'.$id.' : '.$to);
 });
}
```

## `fsCancelReservation`

Annuler la réservation du bénéficiaire.

- Origine : `includes/reservations.php`.
- Destination : `ReservationService::fsCancelReservation` dans `app/Services/ReservationService.php`.
- Paramètres : `(int $id,int $userId)`.
- Retour : `void` — Aucun retour.
- Utilisation : commandes.php.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : fsChangeReservation.

Traitement :

1. Recevoir la demande et le bénéficiaire
2. Déléguer la transition annuler
3. Appliquer les règles de délai et restitution.

Exécution : `ReservationService::fsCancelReservation(...)` à l’emplacement de `fsCancelReservation(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsCancelReservation(int $id,int $userId): void {fsChangeReservation($id,$userId,'annuler');}
```

## `fsValidatePickup`

Confirmer une remise réelle avec un code unique.

- Origine : `includes/reservations.php`.
- Destination : `ReservationService::fsValidatePickup` dans `app/Services/ReservationService.php`.
- Paramètres : `(int $donorId,string $code,bool $handedOver,bool $cash=false)`.
- Retour : `int` — Identifiant de la réservation terminée.
- Utilisation : retrait.php.
- Fonctions natives : strtoupper, trim, preg_match, time, strtotime, date.
- Dépendances : fsAssertActor, fsOne, fsTransaction, fsLockedReservation, fsExec, fsReservationHistory, fsNotify.

Traitement :

1. Contrôler format et tentatives
2. Verrouiller la réservation du donneur et vérifier créneau/statut
3. Enregistrer retrait, éventuelles espèces réelles et historique.

Exécution : `ReservationService::fsValidatePickup(...)` à l’emplacement de `fsValidatePickup(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsValidatePickup(int $donorId,string $code,bool $handedOver,bool $cash=false): int {
 fsAssertActor($donorId,'offreur');$code=strtoupper(trim($code));
 if(!$handedOver||!preg_match('/^[A-F0-9]{6}$/',$code))throw new InvalidArgumentException('Saisissez le code et confirmez la remise réelle des aliments.');
 // Limite locale supplémentaire pour les tentatives de code.
 if((int)($_SESSION['pickup_attempts']??0)>=20&&(int)($_SESSION['pickup_since']??0)>time()-300)throw new DomainException('Trop de codes essayés. Patientez cinq minutes.');
 if((int)($_SESSION['pickup_since']??0)<time()-300){$_SESSION['pickup_attempts']=0;$_SESSION['pickup_since']=time();}
 $_SESSION['pickup_attempts']=($_SESSION['pickup_attempts']??0)+1;
 $base=fsOne('SELECT c.id FROM fs_commandes c JOIN fs_offres o ON o.id=c.offre_id WHERE c.code_retrait=? AND o.offreur_id=?',[$code,$donorId]);
 if(!$base)throw new DomainException('Code inconnu pour vos annonces.');
 return fsTransaction(function()use($base,$donorId,$cash): int {
  $r=fsLockedReservation((int)$base['id']);
  if((int)$r['offreur_id']!==$donorId||$r['statut']!=='confirmee')throw new DomainException('Code déjà utilisé ou réservation non confirmée.');
  if(strtotime($r['retrait_debut'])>time()||strtotime($r['retrait_fin'])<time()||strtotime($r['date_limite'])<time())throw new DomainException('Le retrait doit se faire dans le créneau et avant la date limite.');
  if((float)$r['montant_total']>0&&!$cash)throw new DomainException('Confirmez les espèces réellement reçues lors du retrait.');
  fsExec("UPDATE reservations SET statut='retiree',date_retrait=NOW(),updated_at=NOW(),cash_received_at=? WHERE id=?",[(float)$r['montant_total']>0?date('Y-m-d H:i:s'):null,$r['id']]);
  fsReservationHistory((int)$r['id'],$donorId,'confirmee','recuperee','Remise réelle confirmée par le donneur.');
  fsNotify((int)$r['beneficiaire_id'],'Retrait FS-'.$r['id'].' confirmé. Vous pouvez donner votre avis.');
  return (int)$r['id'];
 });
}
```

## `fsRateDonor`

Enregistrer une évaluation après retrait.

- Origine : `includes/reservations.php`.
- Destination : `ReservationService::fsRateDonor` dans `app/Services/ReservationService.php`.
- Paramètres : `(int $userId,int $reservationId,array $data)`.
- Retour : `void` — Aucun retour.
- Utilisation : commandes.php.
- Fonctions natives : filter_var.
- Dépendances : fsAssertActor, fsTextInput, fsTransaction, fsOne, fsExec.

Traitement :

1. Valider les cinq notes et le commentaire
2. Verrouiller la réservation de l’auteur
3. Exiger un retrait réel et insérer un avis unique.

Exécution : `ReservationService::fsRateDonor(...)` à l’emplacement de `fsRateDonor(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsRateDonor(int $userId,int $reservationId,array $data): void {
 fsAssertActor($userId,'beneficiaire');$scores=[];
 foreach(['note','qualite','conformite','ponctualite','courtoisie'] as $k){
  $n=filter_var($data[$k]??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>5]]);
  if(!$n)throw new InvalidArgumentException('Chaque évaluation doit être comprise entre 1 et 5.');$scores[]=$n;
 }
 $comment=fsTextInput($data,'commentaire',2000);
 try {fsTransaction(function()use($userId,$reservationId,$scores,$comment): void {
  $r=fsOne('SELECT c.*,o.offreur_id FROM fs_commandes c JOIN fs_offres o ON o.id=c.offre_id WHERE c.id=? AND c.beneficiaire_id=? FOR UPDATE',[$reservationId,$userId]);
  if(!$r||$r['statut']!=='recuperee'||!$r['retiree_at'])throw new DomainException('Un retrait réel confirmé est nécessaire pour laisser un avis.');
  fsExec('INSERT INTO reviews(reservation_id,auteur_id,cible_id,note,qualite_produit,conformite,ponctualite,courtoisie,commentaire) VALUES(?,?,?,?,?,?,?,?,?)',[$reservationId,$userId,$r['offreur_id'],...$scores,$comment]);
 });}catch(PDOException $e){if(($e->errorInfo[1]??0)===1062)throw new DomainException('Vous avez déjà évalué ce retrait.');throw $e;}
}
```

## `fsExpireReservations`

Traiter les délais dépassés en ligne de commande.

- Origine : `includes/reservations.php`.
- Destination : `ReservationService::fsExpireReservations` dans `app/Services/ReservationService.php`.
- Paramètres : `()`.
- Retour : `int` — Nombre de réservations expirées.
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : in_array, strtotime, time.
- Dépendances : fsRows, fsTransaction, fsLockedReservation, fsOne, fsExec, fsReservationHistory.

Traitement :

1. Sélectionner les demandes dépassées
2. Verrouiller et expirer avec restitution/historique
3. Fermer les offres expirées et purger les anciens compteurs.

Exécution : `ReservationService::fsExpireReservations(...)` à l’emplacement de `fsExpireReservations(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsExpireReservations(): int {
 if(PHP_SAPI!=='cli')throw new DomainException('Commande réservée à la ligne de commande.');
 $rows=fsRows("SELECT c.id FROM fs_commandes c JOIN fs_offres o ON o.id=c.offre_id WHERE c.statut IN ('en_attente','confirmee') AND (c.retrait_fin<NOW() OR o.date_limite<NOW() OR o.disponible_fin<NOW())");
 $n=0;
 foreach($rows as $row)$n+=fsTransaction(function()use($row): int {
  $r=fsLockedReservation((int)$row['id']);
  $o=fsOne('SELECT disponible_fin FROM fs_offres WHERE id=?',[$r['offre_id']]);
  if(!in_array($r['statut'],['en_attente','confirmee'],true)||(strtotime($r['retrait_fin'])>=time()&&strtotime($r['date_limite'])>=time()&&strtotime($o['disponible_fin'])>=time()))return 0;
  fsExec("UPDATE reservations SET statut='expiree',updated_at=NOW() WHERE id=?",[$r['id']]);
  fsExec('UPDATE listings SET quantite_disponible=LEAST(quantite,quantite_disponible+?) WHERE id=?',[$r['quantite'],$r['offre_id']]);
  fsReservationHistory((int)$r['id'],null,$r['statut'],'expiree','Fin du délai, sans déclaration automatique d’absence.');return 1;
 });
 fsExec("UPDATE listings SET statut='expiree' WHERE statut IN ('publiee','reservee') AND (dlc<NOW() OR retrait_fin<NOW() OR disponible_fin<NOW())");
 fsExec('DELETE FROM auth_attempts WHERE window_start<NOW()-INTERVAL 1 DAY');
 return $n;
}
```

## `fsUpdateUserProfile`

Modifier identité, photo et préférences du compte.

- Origine : `includes/reservations.php`.
- Destination : `ReservationService::fsUpdateUserProfile` dans `app/Services/ReservationService.php`.
- Paramètres : `(int $userId,array $data,array $files=[])`.
- Retour : `void` — Aucun retour.
- Utilisation : profil.php.
- Fonctions natives : strtolower, filter_var, preg_match, is_string.
- Dépendances : fsAssertActor, fsTextInput, fsVerifyPassword, fsHashPassword, fsOne, fsStoreUpload, fsTransaction, fsExec, fs_login_user.

Traitement :

1. Valider les informations et téléversements
2. Exiger le mot de passe actuel pour les changements sensibles
3. Mettre à jour dans une transaction et renouveler la session.

Exécution : `ReservationService::fsUpdateUserProfile(...)` à l’emplacement de `fsUpdateUserProfile(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsUpdateUserProfile(int $userId,array $data,array $files=[]): void {
 $user=fsAssertActor($userId,['beneficiaire','offreur','administrateur']);
 $nom=fsTextInput($data,'nom',100);$prenom=fsTextInput($data,'prenom',100);$email=strtolower(fsTextInput($data,'email',190));
 $city=fsTextInput($data,'ville',100);$phone=fsTextInput($data,'telephone',30,false);
 if(!filter_var($email,FILTER_VALIDATE_EMAIL)||($phone!==''&&!preg_match('/^[+0-9(). -]{6,30}$/',$phone)))throw new InvalidArgumentException('E-mail ou téléphone invalide.');
 $preferences=fsTextInput($data,'preferences',1000,false);$allergens=fsTextInput($data,'allergenes',1000,false);
 $newPassword=$data['new_password']??'';$hash=null;
 if(!is_string($newPassword))throw new InvalidArgumentException('Mot de passe invalide.');
 if($email!==$user['email']||$newPassword!==''){
  if(!is_string($data['current_password']??null)||!fsVerifyPassword($data['current_password'],$user['password_hash']))throw new DomainException('Votre mot de passe actuel est requis pour modifier l’e-mail ou le mot de passe.');
  if($newPassword!==''){
   if($newPassword!==($data['password_confirmation']??''))throw new InvalidArgumentException('Les mots de passe ne correspondent pas.');
   $hash=fsHashPassword($newPassword);
  }
 }
 $photo=fsOne('SELECT photo FROM fs_user_profiles WHERE user_id=?',[$userId])['photo']??null;
 if(($files['photo']['error']??4)!==4)$photo=fsStoreUpload($files['photo']);
 fsTransaction(function()use($userId,$nom,$prenom,$email,$city,$phone,$preferences,$allergens,$photo,$hash): void {
  fsExec('UPDATE users SET nom=?,prenom=?,email=? WHERE id=?',[$nom,$prenom,$email,$userId]);
  if($hash)fsExec('UPDATE users SET mot_de_passe=? WHERE id=?',[$hash,$userId]);
  fsExec('UPDATE users SET ville=?,telephone=?,photo=?,preferences=?,allergenes_evites=? WHERE id=?',[$city,$phone,$photo,$preferences,$allergens===''?null:json_encode($allergens,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE),$userId]);
 });
 fs_login_user(fsOne('SELECT * FROM fs_users WHERE id=?',[$userId]));
}
```

## `fsNewPickupCode`

Conserver le traitement de la fonction PHP originale dans le service indiqué.

- Origine : `includes/reservations.php`.
- Destination : `ReservationService::fsNewPickupCode` dans `app/Services/ReservationService.php`.
- Paramètres : `()`.
- Retour : `string` — même contrat que la fonction source
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : strtoupper, bin2hex, random_bytes.
- Dépendances : fsOne.

Traitement :

1. Recevoir les paramètres de la signature originale.
2. Exécuter le traitement conservé dans la méthode Laravel, avec les dépendances indiquées.
3. Renvoyer le résultat ou la même exception métier.

Exécution : `ReservationService::fsNewPickupCode(...)` à l’emplacement de `fsNewPickupCode(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsNewPickupCode(): string {
 for($i=0;$i<20;$i++){
  $code=strtoupper(bin2hex(random_bytes(3)));
  if(!fsOne('SELECT id FROM reservations WHERE code_retrait=?',[$code]))return $code;
 }
 throw new RuntimeException('Impossible de générer un code de retrait disponible.');
}
```

## `fsReportPeriod`

Déterminer les bornes d’un rapport.

- Origine : `includes/statistics.php`.
- Destination : `StatisticsService::fsReportPeriod` dans `app/Services/StatisticsService.php`.
- Paramètres : `(array $input)`.
- Retour : `array` — Deux dates SQL.
- Utilisation : statistiques.php.
- Fonctions natives : filter_var, date, sprintf.
- Dépendances : fsTextInput.

Traitement :

1. Valider mois et année
2. Accepter une plage de dates stricte si fournie
3. Renvoyer début inclus et fin exclue.

Exécution : `StatisticsService::fsReportPeriod(...)` à l’emplacement de `fsReportPeriod(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsReportPeriod(array $input): array {
 $year=filter_var($input['year']??date('Y'),FILTER_VALIDATE_INT,['options'=>['min_range'=>2000,'max_range'=>2100]]);
 $month=filter_var($input['month']??0,FILTER_VALIDATE_INT,['options'=>['min_range'=>0,'max_range'=>12]]);
 if($year===false||$month===false)throw new InvalidArgumentException('Mois ou année invalide.');
 if(!empty($input['from'])||!empty($input['to'])){
  $from=fsTextInput($input,'from',10);$to=fsTextInput($input,'to',10);
  foreach([$from,$to] as $s){$d=DateTimeImmutable::createFromFormat('!Y-m-d',$s);if(!$d||$d->format('Y-m-d')!==$s)throw new InvalidArgumentException('Période invalide.');}
  if($from>$to)throw new InvalidArgumentException('Période inversée.');
  return [$from.' 00:00:00',(new DateTimeImmutable($to))->modify('+1 day')->format('Y-m-d 00:00:00')];
 }
 $from=sprintf('%04d-%02d-01 00:00:00',$year,$month?:1);
 $to=(new DateTimeImmutable($from))->modify($month?'+1 month':'+1 year')->format('Y-m-d H:i:s');
 return [$from,$to];
}
```

## `fsGetDonorStatistics`

Calculer des indicateurs à partir des données réelles.

- Origine : `includes/statistics.php`.
- Destination : `StatisticsService::fsGetDonorStatistics` dans `app/Services/StatisticsService.php`.
- Paramètres : `(int $donorId,?string $from=null,?string $to=null)`.
- Retour : `array` — Tableau des métriques et séries des cinq graphiques.
- Utilisation : donneur.php, statistiques.php.
- Fonctions natives : COUNT, DATE, DATE_FORMAT, compact.
- Dépendances : fsAssertActor, fsOne, fsRows.

Traitement :

1. Vérifier le donneur et la période
2. Agréger annonces, réservations, vues et avis
3. Grouper publications, catégories et retraits par unité.

Exécution : `StatisticsService::fsGetDonorStatistics(...)` à l’emplacement de `fsGetDonorStatistics(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsGetDonorStatistics(int $donorId,?string $from=null,?string $to=null): array {
 fsAssertActor($donorId,'offreur');$from??='2000-01-01 00:00:00';$to??='2101-01-01 00:00:00';
 $a=[$donorId,$from,$to];
 $listings=fsOne("SELECT COUNT(*) total,
 COALESCE(SUM(published_at IS NOT NULL),0) published,
 COALESCE(SUM(statut='active' AND quantite_disponible>0 AND date_limite>NOW() AND retrait_fin>NOW() AND disponible_debut<=NOW() AND disponible_fin>NOW()),0) active,
 COALESCE(SUM(statut='expiree' OR (statut='active' AND (date_limite<=NOW() OR retrait_fin<=NOW() OR disponible_fin<=NOW()))),0) expired,
 COALESCE(SUM(NOT EXISTS(SELECT 1 FROM fs_commandes c WHERE c.offre_id=fs_offres.id)),0) without_reservation,
 COALESCE(SUM(EXISTS(SELECT 1 FROM fs_commandes c WHERE c.offre_id=fs_offres.id)),0) with_reservation
 FROM fs_offres WHERE offreur_id=? AND created_at>=? AND created_at<?",$a);
 $orders=fsOne("SELECT COUNT(*) total,COALESCE(SUM(c.statut='en_attente'),0) pending,COALESCE(SUM(c.statut='confirmee'),0) confirmed,
 COALESCE(SUM(c.statut='recuperee'),0) picked,COUNT(DISTINCT CASE WHEN c.statut='recuperee' THEN c.beneficiaire_id END) beneficiaries
 FROM fs_commandes c JOIN fs_offres o ON o.id=c.offre_id WHERE o.offreur_id=? AND c.created_at>=? AND c.created_at<?",$a);
 $views=fsOne('SELECT COUNT(*) total,COALESCE(SUM(v.beneficiaire),0) members FROM fs_listing_views v JOIN fs_offres o ON o.id=v.offre_id WHERE o.offreur_id=? AND v.jour>=DATE(?) AND v.jour<DATE(?)',$a);
 $rating=fsOne('SELECT AVG(note) average,COUNT(*) total FROM fs_reviews WHERE donor_id=? AND created_at>=? AND created_at<?',$a);
 $units=fsRows("SELECT c.unite,SUM(c.quantite) quantite FROM fs_commandes c JOIN fs_offres o ON o.id=c.offre_id WHERE o.offreur_id=? AND c.statut='recuperee' AND c.retiree_at>=? AND c.retiree_at<? GROUP BY c.unite",$a);
 $monthly=fsRows("SELECT DATE_FORMAT(published_at,'%Y-%m') label,COUNT(*) value FROM fs_offres WHERE offreur_id=? AND published_at>=? AND published_at<? GROUP BY label ORDER BY label",$a);
 $statuses=fsRows("SELECT c.statut label,COUNT(*) value FROM fs_commandes c JOIN fs_offres o ON o.id=c.offre_id WHERE o.offreur_id=? AND c.created_at>=? AND c.created_at<? GROUP BY c.statut",$a);
 $top=fsRows("SELECT o.titre label,COUNT(*) value FROM fs_listing_views v JOIN fs_offres o ON o.id=v.offre_id WHERE o.offreur_id=? AND v.jour>=DATE(?) AND v.jour<DATE(?) GROUP BY o.id,o.titre ORDER BY value DESC LIMIT 8",$a);
 $categories=fsRows("SELECT cat.nom label,COUNT(*) value FROM fs_commandes c JOIN fs_offres o ON o.id=c.offre_id JOIN categories cat ON cat.id=o.categorie_id WHERE o.offreur_id=? AND c.created_at>=? AND c.created_at<? AND c.statut IN ('en_attente','confirmee','recuperee') GROUP BY cat.id,cat.nom ORDER BY value DESC",$a);
 $impact=fsRows("SELECT DATE_FORMAT(c.retiree_at,'%Y-%m') label,c.unite,SUM(c.quantite) value FROM fs_commandes c JOIN fs_offres o ON o.id=c.offre_id WHERE o.offreur_id=? AND c.statut='recuperee' AND c.retiree_at>=? AND c.retiree_at<? GROUP BY label,c.unite ORDER BY label",$a);
 $listings['published']=(int)fsOne('SELECT COUNT(*) n FROM fs_offres WHERE offreur_id=? AND published_at>=? AND published_at<?',$a)['n'];
 $completed=fsOne("SELECT COUNT(*) n,COUNT(DISTINCT c.beneficiaire_id) beneficiaries FROM fs_commandes c JOIN fs_offres o ON o.id=c.offre_id WHERE o.offreur_id=? AND c.statut='recuperee' AND c.retiree_at>=? AND c.retiree_at<?",$a);
 $orders['picked']=(int)$completed['n'];$orders['beneficiaries']=(int)$completed['beneficiaries'];
 $profile=fsOne('SELECT p.verification,u.type_offreur FROM fs_donor_profiles p JOIN fs_users u ON u.id=p.user_id WHERE p.user_id=?',[$donorId]);
 if(!$profile||($profile['type_offreur']!=='particulier'&&$profile['verification']!=='verifie'))$listings['active']=0;
 return compact('listings','orders','views','rating','units','monthly','statuses','top','categories','impact','from','to');
}
```

## `fsGenerateDonorPdfReport`

Produire un véritable rapport PDF.

- Origine : `includes/statistics.php`.
- Destination : `StatisticsService::fsGenerateDonorPdfReport` dans `app/Services/StatisticsService.php`.
- Paramètres : `(int $donorId,string $from,string $to)`.
- Retour : `string` — Octets PDF, préfixe %PDF.
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : is_file, base64_encode, file_get_contents, substr, is_dir, mkdir.
- Dépendances : fsAssertActor, fsGetDonorStatistics, fsOne, fs_e.

Traitement :

1. Charger Dompdf et les statistiques du donneur
2. Composer logo, période, indicateurs et tableaux d’évolution
3. Rendre le document A4 et renvoyer les octets.

Exécution : `StatisticsService::fsGenerateDonorPdfReport(...)` à l’emplacement de `fsGenerateDonorPdfReport(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsGenerateDonorPdfReport(int $donorId,string $from,string $to): string {
 fsAssertActor($donorId,'offreur');
 $autoload=FOODSHARE_ROOT.'/vendor/autoload.php';
 if(!is_file($autoload))throw new DomainException('Le rapport PDF nécessite composer install.');
 require_once $autoload;
 $stats=fsGetDonorStatistics($donorId,$from,$to);
 $profile=fsOne('SELECT nom_public FROM fs_donor_profiles WHERE user_id=?',[$donorId]);
 $logo='data:image/svg+xml;base64,'.base64_encode(file_get_contents(FOODSHARE_ROOT.'/assets/images/logo.svg'));
 $html='<html><meta charset="utf-8"><style>body{font-family:DejaVu Sans;font-size:11px;color:#164b35}h1{font-size:24px}table{width:100%;border-collapse:collapse;margin-bottom:20px}td,th{padding:8px;border:1px solid #dce5db;text-align:left}img{width:58px}</style><body><img src="'.$logo.'"><h1>FoodShare — Rapport du donneur</h1><h2>'.fs_e($profile['nom_public']??'').'</h2><p>Du '.fs_e(substr($from,0,10)).' au '.fs_e((new DateTimeImmutable($to))->modify('-1 day')->format('Y-m-d')).'</p><table>';
 foreach(['Annonces publiées'=>$stats['listings']['published'],'Réservations'=>$stats['orders']['total'],'Retraits confirmés'=>$stats['orders']['picked'],'Bénéficiaires ayant retiré'=>$stats['orders']['beneficiaries'],'Consultations dédupliquées'=>$stats['views']['total'],'Note moyenne'=>$stats['rating']['average']===null?'Aucun avis':number_format((float)$stats['rating']['average'],2).'/5'] as $k=>$v)$html.='<tr><td>'.fs_e($k).'</td><td>'.fs_e($v).'</td></tr>';
 $html.='</table><h2>Quantités réellement redistribuées</h2><p>';
 foreach($stats['units'] as $u)$html.=fs_e($u['quantite'].' '.$u['unite']).' ; ';
 $html.='</p>';
 foreach(['monthly'=>'Évolution des publications','categories'=>'Catégories demandées','impact'=>'Impact par mois et unité'] as $key=>$title){
  $html.='<h2>'.fs_e($title).'</h2><table><tr><th>Période / catégorie</th><th>Total</th></tr>';
  foreach($stats[$key] as $r)$html.='<tr><td>'.fs_e($r['label']).'</td><td>'.fs_e($r['value'].' '.($r['unite']??'')).'</td></tr>';
  $html.='</table>';
 }
 $html.='<p>Ces données proviennent des enregistrements MySQL du donneur. Les unités alimentaires sont comptabilisées séparément. Réservations comptées par date de création, retraits par date de remise.</p></body></html>';
 $cache=FOODSHARE_ROOT.'/storage/dompdf';if(!is_dir($cache))mkdir($cache,0750,true);
 $options=new Dompdf\Options();$options->set('isRemoteEnabled',false);$options->set('isPhpEnabled',false);$options->set('chroot',FOODSHARE_ROOT.'/assets');
 $options->set('tempDir',$cache);$options->set('fontCache',$cache);
 $pdf=new Dompdf\Dompdf($options);$pdf->loadHtml($html,'UTF-8');$pdf->setPaper('A4');$pdf->render();return $pdf->output();
}
```

## `fsValidateProfessional`

Consigner une décision administrative professionnelle.

- Origine : `includes/statistics.php`.
- Destination : `StatisticsService::fsValidateProfessional` dans `app/Services/StatisticsService.php`.
- Paramètres : `(int $adminId,int $donorId,string $decision,string $reason)`.
- Retour : `void` — Aucun retour.
- Utilisation : admin.php.
- Fonctions natives : in_array, mb_strlen, trim.
- Dépendances : fsAssertActor, fsTransaction, fsOne, fsExec, fsNotify.

Traitement :

1. Vérifier administrateur et décision motivée
2. Verrouiller le profil avec justificatif
3. Enregistrer statut, date, historique et notification.

Exécution : `StatisticsService::fsValidateProfessional(...)` à l’emplacement de `fsValidateProfessional(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsValidateProfessional(int $adminId,int $donorId,string $decision,string $reason): void {
 fsAssertActor($adminId,'administrateur');
 if(!in_array($decision,['verifie','refuse'],true)||mb_strlen($reason)>500||($decision==='refuse'&&trim($reason)===''))throw new InvalidArgumentException('Décision ou motif invalide.');
 fsTransaction(function()use($adminId,$donorId,$decision,$reason): void {
  $p=fsOne("SELECT p.* FROM fs_donor_profiles p JOIN fs_users u ON u.id=p.user_id WHERE p.user_id=? AND u.type_offreur<>'particulier' FOR UPDATE",[$donorId]);
  if(!$p||!$p['justificatif'])throw new DomainException('Profil ou justificatif absent.');
  fsExec('UPDATE business_profiles SET statut_validation=?,motif=?,date_validation=NOW() WHERE user_id=?',[$decision==='verifie'?'valide':'rejete',$reason,$donorId]);
  fsExec('INSERT INTO verification_history(donor_id,admin_id,decision,motif) VALUES(?,?,?,?)',[$donorId,$adminId,$decision,$reason]);
  fsNotify($donorId,'Vérification professionnelle : '.$decision.($reason?' — '.$reason:''));
 });
}
```

## `fs_offers`

Conserver le traitement de la fonction PHP originale dans le service indiqué.

- Origine : `includes/repository.php`.
- Destination : `CatalogueService::fs_offers` dans `app/Services/CatalogueService.php`.
- Paramètres : `()`.
- Retour : `array` — même contrat que la fonction source
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : fs_database, fsGetAvailableListings.

Traitement :

1. Recevoir les paramètres de la signature originale.
2. Exécuter le traitement conservé dans la méthode Laravel, avec les dépendances indiquées.
3. Renvoyer le résultat ou la même exception métier.

Exécution : `CatalogueService::fs_offers(...)` à l’emplacement de `fs_offers(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fs_offers(): array
{
    if (!fs_database()) return [];
    try { return fsGetAvailableListings([],1,24)['offers']; }
    catch (PDOException $e) { return []; }
}
```

## `fs_normalize`

Conserver le traitement de la fonction PHP originale dans le service indiqué.

- Origine : `includes/repository.php`.
- Destination : `CatalogueService::fs_normalize` dans `app/Services/CatalogueService.php`.
- Paramètres : `(string $value)`.
- Retour : `string` — même contrat que la fonction source
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : str_replace, function_exists, mb_strtolower, strtolower, iconv, trim.
- Dépendances : aucune fonction FoodShare supplémentaire.

Traitement :

1. Recevoir les paramètres de la signature originale.
2. Exécuter le traitement conservé dans la méthode Laravel, avec les dépendances indiquées.
3. Renvoyer le résultat ou la même exception métier.

Exécution : `CatalogueService::fs_normalize(...)` à l’emplacement de `fs_normalize(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fs_normalize(string $value): string
{
    $value = str_replace(['-', '’', "'"], ' ', $value);
    $value = function_exists('mb_strtolower') ? mb_strtolower($value, 'UTF-8') : strtolower($value);
    $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);
    return trim(strtolower($ascii === false ? $value : $ascii));
}
```

## `fs_format_availability`

Conserver le traitement de la fonction PHP originale dans le service indiqué.

- Origine : `includes/repository.php`.
- Destination : `CatalogueService::fs_format_availability` dans `app/Services/CatalogueService.php`.
- Paramètres : `(array $offer)`.
- Retour : `string` — même contrat que la fonction source
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : date, explode.
- Dépendances : fs_t.

Traitement :

1. Recevoir les paramètres de la signature originale.
2. Exécuter le traitement conservé dans la méthode Laravel, avec les dépendances indiquées.
3. Renvoyer le résultat ou la même exception métier.

Exécution : `CatalogueService::fs_format_availability(...)` à l’emplacement de `fs_format_availability(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fs_format_availability(array $offer): string
{
    $today = date('Y-m-d');
    $tomorrow = (new DateTimeImmutable('tomorrow'))->format('Y-m-d');
    $label = $offer['date'] === $today ? fs_t("Aujourd'hui") : ($offer['date'] === $tomorrow ? fs_t('Demain') : (new DateTimeImmutable($offer['date']))->format('d/m'));
    $formatTime = static function (string $value): string {
        [$hour, $minute] = explode(':', $value);
        return (int) $hour . 'h' . ($minute === '00' ? '' : $minute);
    };
    return $label . ' ' . $formatTime($offer['start_time']) . ' - ' . $formatTime($offer['end_time']);
}
```

## `fs_filter_offers`

Conserver le filtre pur pour les tests de compatibilité historiques.

- Origine : `includes/repository.php`.
- Destination : `CatalogueService::fs_filter_offers` dans `app/Services/CatalogueService.php`.
- Paramètres : `(array $offers, array $filters = [])`.
- Retour : `array` — Liste filtrée et triée.
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : preg_split, trim, date, array_values, array_filter, implode, str_contains, in_array, filter_var, abs, deg2rad, sin, cos, round, atan2, sqrt, max, usort, strcmp.
- Dépendances : fs_normalize.

Traitement :

1. Normaliser mots-clés, catégories et villes
2. Combiner les filtres sur la liste reçue
3. Calculer les distances et appliquer le tri demandé.

Exécution : `CatalogueService::fs_filter_offers(...)` à l’emplacement de `fs_filter_offers(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fs_filter_offers(array $offers, array $filters = []): array
{
    $terms = preg_split('/\s+/u', fs_normalize((string) ($filters['q'] ?? '')), -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $location = fs_normalize(trim((string) ($filters['location'] ?? '')));
    $category = (string) ($filters['category'] ?? '');
    $availability = (array) ($filters['availability'] ?? []);
    $providers = (array) ($filters['provider'] ?? []);
    $today = date('Y-m-d');
    $tomorrow = (new DateTimeImmutable('tomorrow'))->format('Y-m-d');
    $daysUntilSunday = (7 - (int) date('w')) % 7;
    $weekEnd = (new DateTimeImmutable('today'))->modify('+' . $daysUntilSunday . ' days')->format('Y-m-d');
    $offers = array_values(array_filter($offers, static function (array $offer) use ($terms, $location, $category, $availability, $providers, $today, $tomorrow, $weekEnd): bool {
        $haystack = fs_normalize(implode(' ', [$offer['title'], $offer['description'], $offer['category'], $offer['category_slug'], $offer['city'], $offer['postal_code']]));
        foreach ($terms as $term) {
            if (!str_contains($haystack, $term)) return false;
        }
        if ($category !== '' && $category !== 'all' && $category !== 'toutes' && $offer['category_slug'] !== $category) return false;
        if ($location !== '' && !str_contains(fs_normalize($offer['city'] . ' ' . $offer['postal_code']), $location)) return false;
        if ($providers !== [] && !in_array($offer['provider_type'], $providers, true)) return false;
        if ($availability !== []) {
            $matches = (in_array('today', $availability, true) && $offer['date'] === $today)
                || (in_array('tomorrow', $availability, true) && $offer['date'] === $tomorrow)
                || (in_array('week', $availability, true) && $offer['date'] >= $today && $offer['date'] <= $weekEnd);
            if (!$matches) return false;
        }
        return true;
    }));
    $latitude = filter_var($filters['lat'] ?? null, FILTER_VALIDATE_FLOAT);
    $longitude = filter_var($filters['lng'] ?? null, FILTER_VALIDATE_FLOAT);
    if (($filters['sort'] ?? '') === 'distance' && $latitude !== false && $longitude !== false && abs($latitude) <= 90 && abs($longitude) <= 180) {
        foreach ($offers as &$offer) {
            $dLat = deg2rad($offer['latitude'] - $latitude);
            $dLng = deg2rad($offer['longitude'] - $longitude);
            $a = sin($dLat / 2) ** 2 + cos(deg2rad($latitude)) * cos(deg2rad($offer['latitude'])) * sin($dLng / 2) ** 2;
            $offer['distance'] = round(6371 * 2 * atan2(sqrt($a), sqrt(max(0, 1 - $a))), 2);
        }
        unset($offer);
    }
    $sort = (string) ($filters['sort'] ?? 'newest');
    usort($offers, static function (array $a, array $b) use ($sort): int {
        return match ($sort) {
            'oldest' => strcmp($a['created_at'], $b['created_at']) ?: $b['id'] <=> $a['id'],
            'price_asc' => $a['price'] <=> $b['price'] ?: $a['id'] <=> $b['id'],
            'price_desc' => $b['price'] <=> $a['price'] ?: $a['id'] <=> $b['id'],
            'distance' => ($a['distance'] ?? PHP_FLOAT_MAX) <=> ($b['distance'] ?? PHP_FLOAT_MAX) ?: $a['id'] <=> $b['id'],
            default => strcmp($b['created_at'], $a['created_at']) ?: $a['id'] <=> $b['id'],
        };
    });
    return $offers;
}
```

## `fs_favorite_ids`

Lire les identifiants des favoris de la session.

- Origine : `includes/repository.php`.
- Destination : `CatalogueService::fs_favorite_ids` dans `app/Services/CatalogueService.php`.
- Paramètres : `()`.
- Retour : `array` — Liste d’identifiants.
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : array_map.
- Dépendances : fs_current_user, fs_database.

Traitement :

1. Vérifier un compte bénéficiaire et le PDO
2. Sélectionner ses favoris
3. Convertir les identifiants en entiers.

Exécution : `CatalogueService::fs_favorite_ids(...)` à l’emplacement de `fs_favorite_ids(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fs_favorite_ids(): array
{
    $user = fs_current_user();
    $database = fs_database();
    if ($user === null || $user['role'] !== 'beneficiaire' || $database === null) return [];
    $statement = $database->prepare('SELECT offre_id FROM fs_favoris WHERE user_id = ? ORDER BY created_at DESC');
    $statement->execute([$user['id']]);
    return array_map('intval', $statement->fetchAll(PDO::FETCH_COLUMN));
}
```

## `fs_profiles_available`

Conserver le traitement de la fonction PHP originale dans le service indiqué.

- Origine : `includes/repository.php`.
- Destination : `CatalogueService::fs_profiles_available` dans `app/Services/CatalogueService.php`.
- Paramètres : `()`.
- Retour : `bool` — même contrat que la fonction source
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : fs_database.

Traitement :

1. Recevoir les paramètres de la signature originale.
2. Exécuter le traitement conservé dans la méthode Laravel, avec les dépendances indiquées.
3. Renvoyer le résultat ou la même exception métier.

Exécution : `CatalogueService::fs_profiles_available(...)` à l’emplacement de `fs_profiles_available(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fs_profiles_available(): bool {
 $db=fs_database(); if(!$db)return false;
 try {$db->query('SELECT user_id, ville, telephone FROM fs_user_profiles LIMIT 0'); return true;}
 catch(PDOException $e){return false;}
}
```

## `fs_categories`

Conserver le traitement de la fonction PHP originale dans le service indiqué.

- Origine : `includes/repository.php`.
- Destination : `CatalogueService::fs_categories` dans `app/Services/CatalogueService.php`.
- Paramètres : `()`.
- Retour : `array` — même contrat que la fonction source
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : fs_database.

Traitement :

1. Recevoir les paramètres de la signature originale.
2. Exécuter le traitement conservé dans la méthode Laravel, avec les dépendances indiquées.
3. Renvoyer le résultat ou la même exception métier.

Exécution : `CatalogueService::fs_categories(...)` à l’emplacement de `fs_categories(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fs_categories(): array {
 $defaults=[''=>'Toutes les catégories','plats-prepares'=>'Plats préparés','boulangerie'=>'Boulangerie','fruits-legumes'=>'Fruits & légumes','produits-laitiers'=>'Produits laitiers','boissons'=>'Boissons','conserves'=>'Conserves','produits-secs'=>'Produits secs','autres'=>'Autres'];
 $db=fs_database();
 if(!$db)return $defaults+['viandes-poissons'=>'Viandes & poissons','epicerie'=>'Épicerie'];
 $categories=[''=>'Toutes les catégories'];
 foreach($db->query('SELECT slug, nom FROM categories ORDER BY nom')->fetchAll() as $row)$categories[$row['slug']]=$row['nom'];
 return $categories;
}
```

## `fs_locale`

Conserver le traitement de la fonction PHP originale dans le service indiqué.

- Origine : `includes/i18n.php`.
- Destination : `TranslationService::fs_locale` dans `app/Services/TranslationService.php`.
- Paramètres : `()`.
- Retour : `string` — même contrat que la fonction source
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : is_string, in_array.
- Dépendances : aucune fonction FoodShare supplémentaire.

Traitement :

1. Recevoir les paramètres de la signature originale.
2. Exécuter le traitement conservé dans la méthode Laravel, avec les dépendances indiquées.
3. Renvoyer le résultat ou la même exception métier.

Exécution : `TranslationService::fs_locale(...)` à l’emplacement de `fs_locale(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fs_locale(): string {
    $value = $_SESSION['language'] ?? $_COOKIE['foodshare_language'] ?? 'fr';
    return is_string($value) && in_array($value, ['fr','en','ar'], true) ? $value : 'fr';
}
```

## `fs_dictionary`

Conserver le traitement de la fonction PHP originale dans le service indiqué.

- Origine : `includes/i18n.php`.
- Destination : `TranslationService::fs_dictionary` dans `app/Services/TranslationService.php`.
- Paramètres : `()`.
- Retour : `array` — même contrat que la fonction source
- Utilisation : composants/services ; appels transitifs détaillés dans audit/functions.json.
- Fonctions natives : json_decode, file_get_contents.
- Dépendances : aucune fonction FoodShare supplémentaire.

Traitement :

1. Recevoir les paramètres de la signature originale.
2. Exécuter le traitement conservé dans la méthode Laravel, avec les dépendances indiquées.
3. Renvoyer le résultat ou la même exception métier.

Exécution : `TranslationService::fs_dictionary(...)` à l’emplacement de `fs_dictionary(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fs_dictionary(): array {
    static $dictionary;
    return $dictionary ??= json_decode(file_get_contents(__DIR__ . '/translations.json'), true, 512, JSON_THROW_ON_ERROR);
}
```

## `fs_t`

Conserver le traitement de la fonction PHP originale dans le service indiqué.

- Origine : `includes/i18n.php`.
- Destination : `TranslationService::fs_t` dans `app/Services/TranslationService.php`.
- Paramètres : `(string $text)`.
- Retour : `string` — même contrat que la fonction source
- Utilisation : connexion.php, inscription.php, offres.php.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : fs_dictionary, fs_locale.

Traitement :

1. Recevoir les paramètres de la signature originale.
2. Exécuter le traitement conservé dans la méthode Laravel, avec les dépendances indiquées.
3. Renvoyer le résultat ou la même exception métier.

Exécution : `TranslationService::fs_t(...)` à l’emplacement de `fs_t(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fs_t(string $text): string {
    return fs_dictionary()[$text][fs_locale()] ?? $text;
}
```

## `fs_text`

Conserver le traitement de la fonction PHP originale dans le service indiqué.

- Origine : `includes/i18n.php`.
- Destination : `TranslationService::fs_text` dans `app/Services/TranslationService.php`.
- Paramètres : `(string $text)`.
- Retour : `string` — même contrat que la fonction source
- Utilisation : a-propos.php, admin.php, annonce.php, annonces.php, beneficiaire.php, commandes.php, comment-ca-marche.php, conditions.php, confidentialite.php, connexion.php, contact.php, donneur.php, equipe.php, favoris.php, index.php, inscription.php, offres.php, profil-donneur.php, profil.php, reservations-donneur.php, retrait.php, sources.php, statistiques.php, status.php.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : fs_e, fs_t.

Traitement :

1. Recevoir les paramètres de la signature originale.
2. Exécuter le traitement conservé dans la méthode Laravel, avec les dépendances indiquées.
3. Renvoyer le résultat ou la même exception métier.

Exécution : `TranslationService::fs_text(...)` à l’emplacement de `fs_text(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fs_text(string $text): string { return fs_e(fs_t($text)); }
```

## `fs_json_html`

Conserver le traitement de la fonction PHP originale dans le service indiqué.

- Origine : `includes/i18n.php`.
- Destination : `TranslationService::fs_json_html` dans `app/Services/TranslationService.php`.
- Paramètres : `(mixed $value)`.
- Retour : `string` — même contrat que la fonction source
- Utilisation : beneficiaire.php, favoris.php.
- Fonctions natives : json_encode.
- Dépendances : aucune fonction FoodShare supplémentaire.

Traitement :

1. Recevoir les paramètres de la signature originale.
2. Exécuter le traitement conservé dans la méthode Laravel, avec les dépendances indiquées.
3. Renvoyer le résultat ou la même exception métier.

Exécution : `TranslationService::fs_json_html(...)` à l’emplacement de `fs_json_html(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fs_json_html(mixed $value): string {
    return json_encode($value, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
}
```

## `fs_faq`

Conserver le traitement de la fonction PHP originale dans le service indiqué.

- Origine : `includes/faq.php`.
- Destination : `FaqService::fs_faq` dans `app/Services/FaqService.php`.
- Paramètres : `()`.
- Retour : `array` — même contrat que la fonction source
- Utilisation : comment-ca-marche.php.
- Fonctions natives : json_decode, file_get_contents.
- Dépendances : aucune fonction FoodShare supplémentaire.

Traitement :

1. Recevoir les paramètres de la signature originale.
2. Exécuter le traitement conservé dans la méthode Laravel, avec les dépendances indiquées.
3. Renvoyer le résultat ou la même exception métier.

Exécution : `FaqService::fs_faq(...)` à l’emplacement de `fs_faq(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fs_faq(): array {
 static $faq;
 return $faq ??= json_decode(file_get_contents(__DIR__.'/faq.json'), true, 512, JSON_THROW_ON_ERROR);
}
```

## `fsPageStart`

Conserver le traitement de la fonction PHP originale dans le service indiqué.

- Origine : `includes/space-ui.php`.
- Destination : `PresentationService::fsPageStart` dans `app/Services/PresentationService.php`.
- Paramètres : `(string $title,string $active='')`.
- Retour : `void` — même contrat que la fonction source
- Utilisation : admin.php, annonce.php, annonces.php, beneficiaire.php, carte.php, commandes.php, donneur.php, favoris.php, profil-donneur.php, profil.php, reservations-donneur.php, retrait.php, statistiques.php.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : fs_text.

Traitement :

1. Recevoir les paramètres de la signature originale.
2. Exécuter le traitement conservé dans la méthode Laravel, avec les dépendances indiquées.
3. Renvoyer le résultat ou la même exception métier.

Exécution : `PresentationService::fsPageStart(...)` à l’emplacement de `fsPageStart(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsPageStart(string $title,string $active=''): void {
 $pageTitle=$title;$activePage=$active;require FOODSHARE_ROOT.'/includes/header.php';
 echo '<main id="main-content" class="workspace"><span class="eyebrow">FoodShare · '.fs_text('Votre espace solidaire').'</span><h1>'.fs_text($title).'</h1>';
}
```

## `fsPageEnd`

Conserver le traitement de la fonction PHP originale dans le service indiqué.

- Origine : `includes/space-ui.php`.
- Destination : `PresentationService::fsPageEnd` dans `app/Services/PresentationService.php`.
- Paramètres : `()`.
- Retour : `void` — même contrat que la fonction source
- Utilisation : admin.php, annonce.php, annonces.php, beneficiaire.php, carte.php, commandes.php, donneur.php, favoris.php, profil-donneur.php, profil.php, reservations-donneur.php, retrait.php, statistiques.php.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : aucune fonction FoodShare supplémentaire.

Traitement :

1. Recevoir les paramètres de la signature originale.
2. Exécuter le traitement conservé dans la méthode Laravel, avec les dépendances indiquées.
3. Renvoyer le résultat ou la même exception métier.

Exécution : `PresentationService::fsPageEnd(...)` à l’emplacement de `fsPageEnd(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsPageEnd(): void {echo '</main>';require FOODSHARE_ROOT.'/includes/footer.php';}
```

## `fsErrors`

Conserver le traitement de la fonction PHP originale dans le service indiqué.

- Origine : `includes/space-ui.php`.
- Destination : `PresentationService::fsErrors` dans `app/Services/PresentationService.php`.
- Paramètres : `(array $errors)`.
- Retour : `void` — même contrat que la fonction source
- Utilisation : admin.php, annonce.php, annonces.php, commandes.php, profil-donneur.php, profil.php, reservations-donneur.php, retrait.php, statistiques.php.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : fs_e.

Traitement :

1. Recevoir les paramètres de la signature originale.
2. Exécuter le traitement conservé dans la méthode Laravel, avec les dépendances indiquées.
3. Renvoyer le résultat ou la même exception métier.

Exécution : `PresentationService::fsErrors(...)` à l’emplacement de `fsErrors(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsErrors(array $errors): void {
 if(!$errors)return;echo '<div class="notice notice-error" role="alert"><ul>';
 foreach($errors as $error)echo '<li>'.fs_e($error).'</li>';echo '</ul></div>';
}
```

## `fsField`

Conserver le traitement de la fonction PHP originale dans le service indiqué.

- Origine : `includes/space-ui.php`.
- Destination : `PresentationService::fsField` dans `app/Services/PresentationService.php`.
- Paramètres : `(string $label,string $name,mixed $value='',string $type='text',bool $required=true,string $extra='')`.
- Retour : `void` — même contrat que la fonction source
- Utilisation : admin.php, annonce.php, commandes.php, profil-donneur.php, profil.php, retrait.php, statistiques.php.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : fs_e, fs_text.

Traitement :

1. Recevoir les paramètres de la signature originale.
2. Exécuter le traitement conservé dans la méthode Laravel, avec les dépendances indiquées.
3. Renvoyer le résultat ou la même exception métier.

Exécution : `PresentationService::fsField(...)` à l’emplacement de `fsField(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsField(string $label,string $name,mixed $value='',string $type='text',bool $required=true,string $extra=''): void {
 echo '<div class="form-field"><label for="'.fs_e($name).'">'.fs_text($label).'</label>';
 if($type==='textarea')echo '<textarea id="'.fs_e($name).'" name="'.fs_e($name).'" rows="4" '.($required?'required ':'').$extra.'>'.fs_e($value).'</textarea>';
 else echo '<input id="'.fs_e($name).'" name="'.fs_e($name).'" type="'.fs_e($type).'"'.($type==='file'?'':' value="'.fs_e($value).'"').' '.($required?'required ':'').$extra.'>';
 echo '</div>';
}
```

## `fsSelect`

Conserver le traitement de la fonction PHP originale dans le service indiqué.

- Origine : `includes/space-ui.php`.
- Destination : `PresentationService::fsSelect` dans `app/Services/PresentationService.php`.
- Paramètres : `(string $label,string $name,mixed $value,array $options)`.
- Retour : `void` — même contrat que la fonction source
- Utilisation : admin.php, annonce.php, commandes.php, profil-donneur.php, statistiques.php.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : fs_e, fs_text.

Traitement :

1. Recevoir les paramètres de la signature originale.
2. Exécuter le traitement conservé dans la méthode Laravel, avec les dépendances indiquées.
3. Renvoyer le résultat ou la même exception métier.

Exécution : `PresentationService::fsSelect(...)` à l’emplacement de `fsSelect(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsSelect(string $label,string $name,mixed $value,array $options): void {
 echo '<div class="form-field"><label for="'.fs_e($name).'">'.fs_text($label).'</label><select id="'.fs_e($name).'" name="'.fs_e($name).'">';
 foreach($options as $key=>$text)echo '<option value="'.fs_e($key).'"'.((string)$value===(string)$key?' selected':'').'>'.fs_text($text).'</option>';echo '</select></div>';
}
```

## `fsCsrfField`

Conserver le traitement de la fonction PHP originale dans le service indiqué.

- Origine : `includes/space-ui.php`.
- Destination : `PresentationService::fsCsrfField` dans `app/Services/PresentationService.php`.
- Paramètres : `()`.
- Retour : `void` — même contrat que la fonction source
- Utilisation : admin.php, annonce.php, annonces.php, commandes.php, profil-donneur.php, profil.php, reservations-donneur.php, retrait.php.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : fs_e, fs_csrf_token.

Traitement :

1. Recevoir les paramètres de la signature originale.
2. Exécuter le traitement conservé dans la méthode Laravel, avec les dépendances indiquées.
3. Renvoyer le résultat ou la même exception métier.

Exécution : `PresentationService::fsCsrfField(...)` à l’emplacement de `fsCsrfField(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsCsrfField(): void {echo '<input type="hidden" name="csrf_token" value="'.fs_e(fs_csrf_token()).'">';}
```

## `fsPagination`

Conserver le traitement de la fonction PHP originale dans le service indiqué.

- Origine : `includes/space-ui.php`.
- Destination : `PresentationService::fsPagination` dans `app/Services/PresentationService.php`.
- Paramètres : `(int $page,int $pages,string $route,array $query=[])`.
- Retour : `void` — même contrat que la fonction source
- Utilisation : admin.php, annonces.php, commandes.php, favoris.php, reservations-donneur.php.
- Fonctions natives : http_build_query.
- Dépendances : fs_e, fs_url, fs_text.

Traitement :

1. Recevoir les paramètres de la signature originale.
2. Exécuter le traitement conservé dans la méthode Laravel, avec les dépendances indiquées.
3. Renvoyer le résultat ou la même exception métier.

Exécution : `PresentationService::fsPagination(...)` à l’emplacement de `fsPagination(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsPagination(int $page,int $pages,string $route,array $query=[]): void {
 if($pages<=1)return;echo '<nav class="space-pagination" aria-label="Pagination">';
 foreach(['Précédent'=>$page-1,'Suivant'=>$page+1] as $label=>$p)if($p>=1&&$p<=$pages)echo '<a class="button button-outline" href="'.fs_e(fs_url($route.'?'.http_build_query($query+['page'=>$p]))).'">'.fs_text($label).'</a>';
 echo '<span>'.(int)$page.' / '.(int)$pages.'</span></nav>';
}
```

## `fsDonorProfile`

Conserver le traitement de la fonction PHP originale dans le service indiqué.

- Origine : `includes/space-ui.php`.
- Destination : `PresentationService::fsDonorProfile` dans `app/Services/PresentationService.php`.
- Paramètres : `(array $user)`.
- Retour : `array` — même contrat que la fonction source
- Utilisation : annonce.php, annonces.php, donneur.php, reservations-donneur.php, retrait.php, statistiques.php.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : fsOne, fs_redirect.

Traitement :

1. Recevoir les paramètres de la signature originale.
2. Exécuter le traitement conservé dans la méthode Laravel, avec les dépendances indiquées.
3. Renvoyer le résultat ou la même exception métier.

Exécution : `PresentationService::fsDonorProfile(...)` à l’emplacement de `fsDonorProfile(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsDonorProfile(array $user): array {
 $p=fsOne('SELECT * FROM fs_donor_profiles WHERE user_id=?',[$user['id']]);if(!$p)fs_redirect('profil-donneur.php');return $p;
}
```

## `fsLeafletAssets`

Conserver le traitement de la fonction PHP originale dans le service indiqué.

- Origine : `includes/space-ui.php`.
- Destination : `PresentationService::fsLeafletAssets` dans `app/Services/PresentationService.php`.
- Paramètres : `()`.
- Retour : `void` — même contrat que la fonction source
- Utilisation : profil-donneur.php.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : fs_e, fs_url.

Traitement :

1. Recevoir les paramètres de la signature originale.
2. Exécuter le traitement conservé dans la méthode Laravel, avec les dépendances indiquées.
3. Renvoyer le résultat ou la même exception métier.

Exécution : `PresentationService::fsLeafletAssets(...)` à l’emplacement de `fsLeafletAssets(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsLeafletAssets(): void {
 echo '<link rel="stylesheet" href="'.fs_e(fs_url('assets/vendor/leaflet/leaflet.css')).'"><script defer src="'.fs_e(fs_url('assets/vendor/leaflet/leaflet.js')).'"></script>';
}
```

## `fsOfferSection`

Conserver le traitement de la fonction PHP originale dans le service indiqué.

- Origine : `includes/space-ui.php`.
- Destination : `PresentationService::fsOfferSection` dans `app/Services/PresentationService.php`.
- Paramètres : `(string $title,array $offers)`.
- Retour : `void` — même contrat que la fonction source
- Utilisation : beneficiaire.php, favoris.php.
- Fonctions natives : opérations PHP et dépendances ci-dessous.
- Dépendances : fs_text.

Traitement :

1. Recevoir les paramètres de la signature originale.
2. Exécuter le traitement conservé dans la méthode Laravel, avec les dépendances indiquées.
3. Renvoyer le résultat ou la même exception métier.

Exécution : `PresentationService::fsOfferSection(...)` à l’emplacement de `fsOfferSection(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fsOfferSection(string $title,array $offers): void {
 echo '<section><h2>'.fs_text($title).'</h2><div class="offers-grid">';
 if(!$offers)echo '<p class="muted">'.fs_text('Aucune offre disponible pour le moment.').'</p>';
 foreach($offers as $offer)require FOODSHARE_ROOT.'/includes/offre-card.php';
 echo '</div></section>';
}
```

## `fs_icon`

Conserver le traitement de la fonction PHP originale dans le service indiqué.

- Origine : `includes/icons.php`.
- Destination : `IconService::fs_icon` dans `app/Services/IconService.php`.
- Paramètres : `(string $name, string $class = '')`.
- Retour : `string` — même contrat que la fonction source
- Utilisation : admin.php, index.php, offres.php.
- Fonctions natives : htmlspecialchars.
- Dépendances : aucune fonction FoodShare supplémentaire.

Traitement :

1. Recevoir les paramètres de la signature originale.
2. Exécuter le traitement conservé dans la méthode Laravel, avec les dépendances indiquées.
3. Renvoyer le résultat ou la même exception métier.

Exécution : `IconService::fs_icon(...)` à l’emplacement de `fs_icon(...)`. Paramètres exacts ci-dessus ; exemples et assertions dans tests/Feature/MigrationContractTest.php, tests/migration-functional.php et tests/migration-concurrency.php.

```php
function fs_icon(string $name, string $class = ''): string
{
    $safe = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    return '<svg class="icon ' . htmlspecialchars($class, ENT_QUOTES, 'UTF-8') . '" aria-hidden="true"><use href="#icon-' . $safe . '"></use></svg>';
}
```

## Infrastructure du bootstrap

fs_e conserve htmlspecialchars ; fs_url utilise la racine de la requête Laravel ; fs_csrf_token/fs_verify_csrf utilisent le token de la session Laravel. fs_current_user passe par Auth et la vue de rôle ; fs_login_user utilise Auth::login avec régénération. fs_flash/fs_flashes utilisent la session ; fs_redirect/fs_json produisent des réponses Laravel. fs_database utilise la connexion Laravel, fs_is_database_available lit la version native, fs_database_help conserve le message original et l'alias CLI database/install.php reste disponible.

## Fonctions de maintenance et de tests

L'inventaire `audit/all-declared-functions.json` répertorie aussi les fonctions CLI/tests d'origine. Ces outils ne sont pas des endpoints web. Leurs sources sont conservées sous docs/legacy-database et tests/original ; ils ne doivent jamais être exécutés tels quels sur la base d'origine. Les remplacements opérationnels sont tools/clone-database.php (copie/sauvegarde), database/install.php (baseline), database/expire.php (expiration), tests/migration-* (tests isolés). Aucun ancien script de provisionnement ou de démonstration n'est exécuté automatiquement.

## Signatures et exemples d'infrastructure

### fs_e

- Ancien chemin : includes/bootstrap.php ; nouveau : app/Support/core.php.
- Paramètres : `mixed $value`.
- Retour : `string`.
- Étapes : recevoir les paramètres ; déléguer au mécanisme Laravel correspondant décrit ci-dessus ; retourner le résultat ou la réponse HTTP.
- Pages : header/footer et Controllers d'authentification, de formulaires et d'actions ; les fonctions de base de données sont des dépendances de tous les services SQL.
- Exemple : fs_e('<b>Test</b>') → '&lt;b&gt;Test&lt;/b&gt;'.

### fs_url

- Ancien chemin : includes/bootstrap.php ; nouveau : app/Support/core.php.
- Paramètres : `string $path = ''`.
- Retour : `string`.
- Étapes : recevoir les paramètres ; déléguer au mécanisme Laravel correspondant décrit ci-dessus ; retourner le résultat ou la réponse HTTP.
- Pages : header/footer et Controllers d'authentification, de formulaires et d'actions ; les fonctions de base de données sont des dépendances de tous les services SQL.
- Exemple : fs_url('offres.php?page=2') → '/offres.php?page=2' sur le serveur local.

### fs_csrf_token

- Ancien chemin : includes/bootstrap.php ; nouveau : app/Support/core.php.
- Paramètres : ``.
- Retour : `string`.
- Étapes : recevoir les paramètres ; déléguer au mécanisme Laravel correspondant décrit ci-dessus ; retourner le résultat ou la réponse HTTP.
- Pages : header/footer et Controllers d'authentification, de formulaires et d'actions ; les fonctions de base de données sont des dépendances de tous les services SQL.
- Exemple : fs_csrf_token() → token de la session courante.

### fs_verify_csrf

- Ancien chemin : includes/bootstrap.php ; nouveau : app/Support/core.php.
- Paramètres : ``.
- Retour : `bool`.
- Étapes : recevoir les paramètres ; déléguer au mécanisme Laravel correspondant décrit ci-dessus ; retourner le résultat ou la réponse HTTP.
- Pages : header/footer et Controllers d'authentification, de formulaires et d'actions ; les fonctions de base de données sont des dépendances de tous les services SQL.
- Exemple : POST avec csrf_token=fs_csrf_token() → true ; token altéré → false.

### fs_current_user

- Ancien chemin : includes/bootstrap.php ; nouveau : app/Support/core.php.
- Paramètres : ``.
- Retour : `?array`.
- Étapes : recevoir les paramètres ; déléguer au mécanisme Laravel correspondant décrit ci-dessus ; retourner le résultat ou la réponse HTTP.
- Pages : header/footer et Controllers d'authentification, de formulaires et d'actions ; les fonctions de base de données sont des dépendances de tous les services SQL.
- Exemple : fs_current_user() → null sans connexion ; tableau id/prenom/nom/email/role/type_offreur/statut après connexion.

### fs_login_user

- Ancien chemin : includes/bootstrap.php ; nouveau : app/Support/core.php.
- Paramètres : `array $user`.
- Retour : `void`.
- Étapes : recevoir les paramètres ; déléguer au mécanisme Laravel correspondant décrit ci-dessus ; retourner le résultat ou la réponse HTTP.
- Pages : header/footer et Controllers d'authentification, de formulaires et d'actions ; les fonctions de base de données sont des dépendances de tous les services SQL.
- Exemple : fs_login_user(['id'=>42]) → Auth connecté au compte actif 42 ; session et token régénérés.

### fs_flash

- Ancien chemin : includes/bootstrap.php ; nouveau : app/Support/core.php.
- Paramètres : `string $type, string $message`.
- Retour : `void`.
- Étapes : recevoir les paramètres ; déléguer au mécanisme Laravel correspondant décrit ci-dessus ; retourner le résultat ou la réponse HTTP.
- Pages : header/footer et Controllers d'authentification, de formulaires et d'actions ; les fonctions de base de données sont des dépendances de tous les services SQL.
- Exemple : fs_flash('success','Annonce enregistrée.') → message stocké pour la prochaine page.

### fs_flashes

- Ancien chemin : includes/bootstrap.php ; nouveau : app/Support/core.php.
- Paramètres : ``.
- Retour : `array`.
- Étapes : recevoir les paramètres ; déléguer au mécanisme Laravel correspondant décrit ci-dessus ; retourner le résultat ou la réponse HTTP.
- Pages : header/footer et Controllers d'authentification, de formulaires et d'actions ; les fonctions de base de données sont des dépendances de tous les services SQL.
- Exemple : fs_flashes() → [['type'=>'success','message'=>'Annonce enregistrée.']] puis [] au prochain appel.

### fs_redirect

- Ancien chemin : includes/bootstrap.php ; nouveau : app/Support/core.php.
- Paramètres : `string $path`.
- Retour : `never`.
- Étapes : recevoir les paramètres ; déléguer au mécanisme Laravel correspondant décrit ci-dessus ; retourner le résultat ou la réponse HTTP.
- Pages : header/footer et Controllers d'authentification, de formulaires et d'actions ; les fonctions de base de données sont des dépendances de tous les services SQL.
- Exemple : fs_redirect('commandes.php') → réponse HTTP 303 Location: /commandes.php.

### fs_json

- Ancien chemin : includes/bootstrap.php ; nouveau : app/Support/core.php.
- Paramètres : `array $payload, int $status = 200`.
- Retour : `never`.
- Étapes : recevoir les paramètres ; déléguer au mécanisme Laravel correspondant décrit ci-dessus ; retourner le résultat ou la réponse HTTP.
- Pages : header/footer et Controllers d'authentification, de formulaires et d'actions ; les fonctions de base de données sont des dépendances de tous les services SQL.
- Exemple : fs_json(['success'=>true],201) → HTTP 201 application/json.

### fs_database

- Ancien chemin : includes/bootstrap.php ; nouveau : app/Support/core.php.
- Paramètres : ``.
- Retour : `?PDO`.
- Étapes : recevoir les paramètres ; déléguer au mécanisme Laravel correspondant décrit ci-dessus ; retourner le résultat ou la réponse HTTP.
- Pages : header/footer et Controllers d'authentification, de formulaires et d'actions ; les fonctions de base de données sont des dépendances de tous les services SQL.
- Exemple : fs_database() → PDO de Laravel ; null si connexion indisponible.

### fs_is_database_available

- Ancien chemin : includes/bootstrap.php ; nouveau : app/Support/core.php.
- Paramètres : ``.
- Retour : `bool`.
- Étapes : recevoir les paramètres ; déléguer au mécanisme Laravel correspondant décrit ci-dessus ; retourner le résultat ou la réponse HTTP.
- Pages : header/footer et Controllers d'authentification, de formulaires et d'actions ; les fonctions de base de données sont des dépendances de tous les services SQL.
- Exemple : fs_is_database_available() → true si la version native existe.

### fs_database_help

- Ancien chemin : includes/bootstrap.php ; nouveau : app/Support/core.php.
- Paramètres : ``.
- Retour : `string`.
- Étapes : recevoir les paramètres ; déléguer au mécanisme Laravel correspondant décrit ci-dessus ; retourner le résultat ou la réponse HTTP.
- Pages : header/footer et Controllers d'authentification, de formulaires et d'actions ; les fonctions de base de données sont des dépendances de tous les services SQL.
- Exemple : fs_database_help() → message d'aide historique traduit.

Le cookie de langue Laravel est `foodshare_laravel_language`, distinct du cookie PHP `foodshare_language` pour permettre les comparaisons sans écraser les préférences de l'original. Une préférence PHP existante valide peut être lue comme valeur de départ ; toutes les langues restent contrôlées par liste blanche.
