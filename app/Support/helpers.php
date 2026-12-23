<?php
declare(strict_types=1);
// Façade de compatibilité : chaque traitement métier réside dans un service Laravel.
function fsDb(): PDO { return \App\Services\AuthService::fsDb(...func_get_args()); }
function fsRows(string $sql,array $args=[]): array { return \App\Services\AuthService::fsRows(...func_get_args()); }
function fsOne(string $sql,array $args=[]): ?array { return \App\Services\AuthService::fsOne(...func_get_args()); }
function fsExec(string $sql,array $args=[]): int { return \App\Services\AuthService::fsExec(...func_get_args()); }
function fsTransaction(callable $work): mixed { return \App\Services\AuthService::fsTransaction(...func_get_args()); }
function fsHashPassword(string $password): string { return \App\Services\AuthService::fsHashPassword(...func_get_args()); }
function fsVerifyPassword(string $password,string $hash): bool { return \App\Services\AuthService::fsVerifyPassword(...func_get_args()); }
function fsTextInput(array $data,string $key,int $max,bool $required=true): string { return \App\Services\AuthService::fsTextInput(...func_get_args()); }
function fsRegisterUser(array $data): array { return \App\Services\AuthService::fsRegisterUser(...func_get_args()); }
function fsLoginUser(string $email,string $password): array { return \App\Services\AuthService::fsLoginUser(...func_get_args()); }
function fsRoleHome(array $user): string { return \App\Services\AuthService::fsRoleHome(...func_get_args()); }
function fsRedirectByRole(array $user): never { \App\Services\AuthService::fsRedirectByRole(...func_get_args()); }
function fsRequireRole(string|array $roles): array { return \App\Services\AuthService::fsRequireRole(...func_get_args()); }
function fsAssertActor(int $id,string|array $roles): array { return \App\Services\AuthService::fsAssertActor(...func_get_args()); }
function fsPublicError(Throwable $e): string { return \App\Services\AuthService::fsPublicError(...func_get_args()); }
function fsNotify(int $userId,string $message): void { \App\Services\AuthService::fsNotify(...func_get_args()); }
function fsValidateImageUpload(array $file): array { return \App\Services\ListingService::fsValidateImageUpload(...func_get_args()); }
function fsStoreUpload(array $file,bool $private=false): string { return \App\Services\ListingService::fsStoreUpload(...func_get_args()); }
function fsUploadedPhotos(array $files): array { return \App\Services\ListingService::fsUploadedPhotos(...func_get_args()); }
function fsCoordinates(mixed $lat,mixed $lng,bool $required=false): array { return \App\Services\ListingService::fsCoordinates(...func_get_args()); }
function fsSaveDonorLocation(int $userId,mixed $lat,mixed $lng): void { \App\Services\ListingService::fsSaveDonorLocation(...func_get_args()); }
function fsCreateDonorProfile(int $userId,array $data,array $files=[]): void { \App\Services\ListingService::fsCreateDonorProfile(...func_get_args()); }
function fsCanPublish(int $userId): array { return \App\Services\ListingService::fsCanPublish(...func_get_args()); }
function fsDate(string $value): string { return \App\Services\ListingService::fsDate(...func_get_args()); }
function fsValidateListingData(array $data): array { return \App\Services\ListingService::fsValidateListingData(...func_get_args()); }
function fsWriteListing(?int $listingId,int $userId,array $data,array $photos=[]): int { return \App\Services\ListingService::fsWriteListing(...func_get_args()); }
function fsCreateListing(int $userId,array $data,array $photos=[]): int { return \App\Services\ListingService::fsCreateListing(...func_get_args()); }
function fsUpdateListing(int $id,int $userId,array $data,array $photos=[]): int { return \App\Services\ListingService::fsUpdateListing(...func_get_args()); }
function fsListingStatus(int $id,int $userId,string $action): void { \App\Services\ListingService::fsListingStatus(...func_get_args()); }
function fsCalculateDistance(float $lat1,float $lng1,float $lat2,float $lng2): float { return \App\Services\ListingService::fsCalculateDistance(...func_get_args()); }
function fsPublicListingWhere(): string { return \App\Services\ListingService::fsPublicListingWhere(...func_get_args()); }
function fsListingPayload(array $o): array { return \App\Services\ListingService::fsListingPayload(...func_get_args()); }
function fsGetAvailableListings(array $filters=[],int $page=1,int $limit=6): array { return \App\Services\ListingService::fsGetAvailableListings(...func_get_args()); }
function fsGetNearbyDonors(?float $lat,?float $lng,float $radius=5,string $city=''): array { return \App\Services\ListingService::fsGetNearbyDonors(...func_get_args()); }
function fsRecordView(int $id): void { \App\Services\ListingService::fsRecordView(...func_get_args()); }
function fsGetFavoriteListings(int $userId,int $limit=12,int $offset=0): array { return \App\Services\ListingService::fsGetFavoriteListings(...func_get_args()); }
function fsNativeListingColumns(array $values): array { return \App\Services\ListingService::fsNativeListingColumns(...func_get_args()); }
function fsAddFavorite(int $userId,int $offerId): void { \App\Services\ReservationService::fsAddFavorite(...func_get_args()); }
function fsRemoveFavorite(int $userId,int $offerId): void { \App\Services\ReservationService::fsRemoveFavorite(...func_get_args()); }
function fsCheckReservationLimit(int $userId): void { \App\Services\ReservationService::fsCheckReservationLimit(...func_get_args()); }
function fsCheckAvailability(array $offer,int $quantity): void { \App\Services\ReservationService::fsCheckAvailability(...func_get_args()); }
function fsReservationHistory(int $id,?int $actor,?string $from,string $to,string $reason=''): void { \App\Services\ReservationService::fsReservationHistory(...func_get_args()); }
function fsCreateReservation(int $userId,int $offerId,int $quantity): array { return \App\Services\ReservationService::fsCreateReservation(...func_get_args()); }
function fsLockedReservation(int $id): array { return \App\Services\ReservationService::fsLockedReservation(...func_get_args()); }
function fsChangeReservation(int $id,int $actor,string $action,string $reason=''): void { \App\Services\ReservationService::fsChangeReservation(...func_get_args()); }
function fsCancelReservation(int $id,int $userId): void { \App\Services\ReservationService::fsCancelReservation(...func_get_args()); }
function fsValidatePickup(int $donorId,string $code,bool $handedOver,bool $cash=false): int { return \App\Services\ReservationService::fsValidatePickup(...func_get_args()); }
function fsRateDonor(int $userId,int $reservationId,array $data): void { \App\Services\ReservationService::fsRateDonor(...func_get_args()); }
function fsExpireReservations(): int { return \App\Services\ReservationService::fsExpireReservations(...func_get_args()); }
function fsUpdateUserProfile(int $userId,array $data,array $files=[]): void { \App\Services\ReservationService::fsUpdateUserProfile(...func_get_args()); }
function fsNewPickupCode(): string { return \App\Services\ReservationService::fsNewPickupCode(...func_get_args()); }
function fsReportPeriod(array $input): array { return \App\Services\StatisticsService::fsReportPeriod(...func_get_args()); }
function fsGetDonorStatistics(int $donorId,?string $from=null,?string $to=null): array { return \App\Services\StatisticsService::fsGetDonorStatistics(...func_get_args()); }
function fsGenerateDonorPdfReport(int $donorId,string $from,string $to): string { return \App\Services\StatisticsService::fsGenerateDonorPdfReport(...func_get_args()); }
function fsValidateProfessional(int $adminId,int $donorId,string $decision,string $reason): void { \App\Services\StatisticsService::fsValidateProfessional(...func_get_args()); }
function fs_offers(): array { return \App\Services\CatalogueService::fs_offers(...func_get_args()); }
function fs_normalize(string $value): string { return \App\Services\CatalogueService::fs_normalize(...func_get_args()); }
function fs_format_availability(array $offer): string { return \App\Services\CatalogueService::fs_format_availability(...func_get_args()); }
function fs_filter_offers(array $offers, array $filters = []): array { return \App\Services\CatalogueService::fs_filter_offers(...func_get_args()); }
function fs_favorite_ids(): array { return \App\Services\CatalogueService::fs_favorite_ids(...func_get_args()); }
function fs_profiles_available(): bool { return \App\Services\CatalogueService::fs_profiles_available(...func_get_args()); }
function fs_categories(): array { return \App\Services\CatalogueService::fs_categories(...func_get_args()); }
function fs_locale(): string { return \App\Services\TranslationService::fs_locale(...func_get_args()); }
function fs_dictionary(): array { return \App\Services\TranslationService::fs_dictionary(...func_get_args()); }
function fs_t(string $text): string { return \App\Services\TranslationService::fs_t(...func_get_args()); }
function fs_text(string $text): string { return \App\Services\TranslationService::fs_text(...func_get_args()); }
function fs_json_html(mixed $value): string { return \App\Services\TranslationService::fs_json_html(...func_get_args()); }
function fs_faq(): array { return \App\Services\FaqService::fs_faq(...func_get_args()); }
function fsPageStart(string $title,string $active=''): void { \App\Services\PresentationService::fsPageStart(...func_get_args()); }
function fsPageEnd(): void { \App\Services\PresentationService::fsPageEnd(...func_get_args()); }
function fsErrors(array $errors): void { \App\Services\PresentationService::fsErrors(...func_get_args()); }
function fsField(string $label,string $name,mixed $value='',string $type='text',bool $required=true,string $extra=''): void { \App\Services\PresentationService::fsField(...func_get_args()); }
function fsSelect(string $label,string $name,mixed $value,array $options): void { \App\Services\PresentationService::fsSelect(...func_get_args()); }
function fsCsrfField(): void { \App\Services\PresentationService::fsCsrfField(...func_get_args()); }
function fsPagination(int $page,int $pages,string $route,array $query=[]): void { \App\Services\PresentationService::fsPagination(...func_get_args()); }
function fsDonorProfile(array $user): array { return \App\Services\PresentationService::fsDonorProfile(...func_get_args()); }
function fsLeafletAssets(): void { \App\Services\PresentationService::fsLeafletAssets(...func_get_args()); }
function fsOfferSection(string $title,array $offers): void { \App\Services\PresentationService::fsOfferSection(...func_get_args()); }
function fs_icon(string $name, string $class = ''): string { return \App\Services\IconService::fs_icon(...func_get_args()); }
