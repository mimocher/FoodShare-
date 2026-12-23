<?php
declare(strict_types=1);
// Sans dépendance Composer, sans connexion MySQL.
$root = dirname(__DIR__);
foreach ([
    'bootstrap/cache', 'storage/logs', 'storage/framework/cache/data',
    'storage/framework/sessions', 'storage/framework/views', 'storage/framework/testing',
    'storage/app/private/verification', 'storage/app/private/dompdf',
    'storage/app/migration', 'public/uploads/photos',
] as $directory) {
    $path = $root.'/'.$directory;
    if (!is_dir($path) && !mkdir($path, 0750, true) && !is_dir($path)) {
        throw new RuntimeException('Création impossible : '.$directory);
    }
}
echo "Répertoires Laravel préparés ; aucun fichier existant modifié.\n";
