<?php
declare(strict_types=1);
use App\Support\DatabaseInstallPlan;
$root = dirname(__DIR__);
require_once $root.'/app/Support/DatabaseInstallPlan.php';
$apply = in_array('--apply-empty', $argv, true);
$dryRun = in_array('--dry-run', $argv, true);
$options = getopt('', ['dry-run', 'apply-empty', 'database:']);
$database = (string)($options['database'] ?? 'foodshare_laravel');
foreach (array_slice($argv, 1) as $argument) {
    if (!in_array($argument, ['--dry-run', '--apply-empty'], true)
        && !str_starts_with($argument, '--database=')) {
        throw new InvalidArgumentException('Option inconnue. Utilisez --dry-run ou --apply-empty et --database=nom.');
    }
}
if ($apply && $dryRun) {
    throw new InvalidArgumentException('Choisissez --dry-run ou --apply-empty.');
}
$plan = DatabaseInstallPlan::build($root.'/database/schema', $database);
if (!$apply) {
    echo "-- Plan hors connexion : ".$database."; aucune écriture MySQL.\n";
    foreach ($plan as $object) {
        echo $object['sql'].";\n\n";
    }
    exit(0);
}
require $root.'/vendor/autoload.php';
$app = require $root.'/bootstrap/app.php';
if ($database === 'foodshare_laravel_test') {
    if (!is_file($root.'/.env.testing')) {
        throw new RuntimeException('Créez .env.testing avant une installation de test.');
    }
    $app->loadEnvironmentFrom('.env.testing');
}
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$connection = Illuminate\Support\Facades\DB::connection('maintenance');
if ($connection->getDriverName() !== 'mysql' || $connection->getDatabaseName() !== $database) {
    throw new RuntimeException('La base demandée doit correspondre à la connexion maintenance du fichier .env.');
}
$pdo = $connection->getPdo();
$pdo->exec('SET NAMES utf8mb4 COLLATE utf8mb4_general_ci');
foreach ([
    'SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=?',
    'SELECT ROUTINE_NAME FROM information_schema.ROUTINES WHERE ROUTINE_SCHEMA=?',
    'SELECT EVENT_NAME FROM information_schema.EVENTS WHERE EVENT_SCHEMA=?',
] as $query) {
    $statement = $pdo->prepare($query);
    $statement->execute([$database]);
    DatabaseInstallPlan::assertEmpty($statement->fetchAll(PDO::FETCH_COLUMN));
}
try {
    foreach ($plan as $object) {
        $pdo->exec($object['sql']);
        echo 'Créé : '.$object['type'].' '.$object['name'].PHP_EOL;
    }
} catch (Throwable $error) {
    fwrite(STDERR, "Installation interrompue. Le DDL MySQL peut être partiel ; aucune suppression automatique. Faites examiner cette base dédiée avant toute nouvelle tentative.\n");
    throw $error;
}
echo "23 tables et 14 vues créées, sans données utilisateurs. Exécutez ensuite la baseline Laravel et le seeder de référence selon le guide.\n";
