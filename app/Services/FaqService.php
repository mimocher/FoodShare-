<?php
declare(strict_types=1);
namespace App\Services;
use PDO; use PDOException; use Throwable; use RuntimeException; use DomainException; use InvalidArgumentException; use LogicException; use DateTimeImmutable; use finfo; use Dompdf;

final class FaqService
{
public static function fs_faq(): array {
 static $faq;
 return $faq ??= json_decode(file_get_contents(resource_path('foodshare/faq.json')), true, 512, JSON_THROW_ON_ERROR);
}
}
