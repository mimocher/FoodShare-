<?php
declare(strict_types=1);
namespace App\Support;
use InvalidArgumentException;
use RuntimeException;

/** Plan DDL de première installation. Aucun accès réseau ou MySQL. */
final class DatabaseInstallPlan
{
    public static function assertTarget(string $database): void
    {
        if (!in_array($database, ['foodshare_laravel', 'foodshare_laravel_test'], true)) {
            throw new InvalidArgumentException('Seules les bases Laravel dédiées sont autorisées.');
        }
    }

    public static function assertEmpty(array $objects): void
    {
        if ($objects !== []) {
            throw new RuntimeException('Installation refusée : la base contient déjà des objets.');
        }
    }

    public static function build(string $schemaDirectory, string $database): array
    {
        self::assertTarget($database);
        $tables = json_decode(file_get_contents($schemaDirectory.'/baseline-tables.json'), true, 512, JSON_THROW_ON_ERROR);
        $views = json_decode(file_get_contents($schemaDirectory.'/baseline-views.json'), true, 512, JSON_THROW_ON_ERROR);
        if (count($tables) !== 23 || count($views) !== 14) {
            throw new RuntimeException('Baseline incomplète : 23 tables et 14 vues attendues.');
        }
        $pending = $tables;
        $ordered = [];
        while ($pending !== []) {
            $progress = false;
            foreach ($pending as $name => $ddl) {
                if (!preg_match('/^[a-z_]+$/D', $name) || !str_starts_with($ddl, 'CREATE TABLE `'.$name.'` (')
                    || preg_match('/;|\b(?:INSERT|REPLACE|DEFINER|GRANT|DROP|TRUNCATE)\b/i', $ddl)) {
                    throw new RuntimeException('DDL de table refusé : '.$name);
                }
                preg_match_all('/REFERENCES `([a-z_]+)`/', $ddl, $matches);
                foreach ($matches[1] as $dependency) {
                    if (!array_key_exists($dependency, $tables)) {
                        throw new RuntimeException('Dépendance inconnue : '.$dependency);
                    }
                }
                if (array_diff($matches[1], array_keys($ordered)) !== []) {
                    continue;
                }
                $ordered[$name] = $ddl;
                unset($pending[$name]);
                $progress = true;
            }
            if (!$progress) {
                throw new RuntimeException('Cycle de clés étrangères : aucun DDL exécuté.');
            }
        }
        $plan = [];
        foreach ($ordered as $name => $ddl) {
            $plan[] = ['type' => 'table', 'name' => $name, 'sql' => $ddl];
        }
        foreach ($views as $name => $select) {
            if (!preg_match('/^fs_[a-z_]+$/D', $name) || !str_starts_with(strtolower($select), 'select ')
                || preg_match('/;|\b(?:INSERT|REPLACE|DEFINER|GRANT|DROP|TRUNCATE)\b/i', $select)) {
                throw new RuntimeException('Définition de vue refusée : '.$name);
            }
            // Seuls les identifiants de schéma de la baseline sont réécrits.
            $select = str_replace('`foodshare`.', '`'.$database.'`.', $select);
            preg_match_all('/`'.preg_quote($database, '/').'`\.`([a-z_]+)`/', $select, $matches);
            foreach ($matches[1] as $dependency) {
                if (!array_key_exists($dependency, $tables)) {
                    throw new RuntimeException('Dépendance de vue inconnue : '.$dependency);
                }
            }
            $plan[] = ['type' => 'view', 'name' => $name,
                'sql' => 'CREATE SQL SECURITY INVOKER VIEW `'.$name.'` AS '.$select];
        }
        return $plan;
    }
}
