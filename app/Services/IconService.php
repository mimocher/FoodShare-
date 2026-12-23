<?php
declare(strict_types=1);
namespace App\Services;
use PDO; use PDOException; use Throwable; use RuntimeException; use DomainException; use InvalidArgumentException; use LogicException; use DateTimeImmutable; use finfo; use Dompdf;

final class IconService
{
public static function fs_icon(string $name, string $class = ''): string
{
    $safe = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    return '<svg class="icon ' . htmlspecialchars($class, ENT_QUOTES, 'UTF-8') . '" aria-hidden="true"><use href="#icon-' . $safe . '"></use></svg>';
}
}
