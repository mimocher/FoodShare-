<?php
declare(strict_types=1);
namespace App\Services;
use PDO; use PDOException; use Throwable; use RuntimeException; use DomainException; use InvalidArgumentException; use LogicException; use DateTimeImmutable; use finfo; use Dompdf;

final class TranslationService
{
public static function fs_locale(): string {
    $value = fs_session()['language'] ?? request()->cookie('foodshare_laravel_language') ?? ($_COOKIE['foodshare_language'] ?? null) ?? 'fr';
    return is_string($value) && in_array($value, ['fr','en','ar'], true) ? $value : 'fr';
}

public static function fs_dictionary(): array {
    static $dictionary;
    return $dictionary ??= json_decode(file_get_contents(resource_path('foodshare/translations.json')), true, 512, JSON_THROW_ON_ERROR);
}

public static function fs_t(string $text): string {
    return fs_dictionary()[$text][fs_locale()] ?? $text;
}

public static function fs_text(string $text): string { return fs_e(fs_t($text)); }

public static function fs_json_html(mixed $value): string {
    return json_encode($value, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
}
}
