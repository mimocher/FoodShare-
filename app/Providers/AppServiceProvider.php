<?php
namespace App\Providers;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
class AppServiceProvider extends ServiceProvider {
 public function register():void{$this->app->singleton(\App\Support\FoodShareSession::class);}
 public function boot():void{
  if(!defined('FOODSHARE_ROOT'))define('FOODSHARE_ROOT',base_path());
  // Aucun code applicatif Laravel n'est autorisé à cibler la base originale.
  foreach(['mysql','maintenance'] as $connection)if(!in_array(config('database.connections.'.$connection.'.database'),['foodshare_laravel','foodshare_laravel_test'],true))throw new \RuntimeException('Base Laravel non autorisée. Utilisez une copie dédiée.');
  if($this->app->environment('testing')&&config('database.connections.mysql.database')!=='foodshare_laravel_test')throw new \RuntimeException('Tests limités à foodshare_laravel_test.');
  DB::listen(function($query){if($query->connectionName!=='sqlite'&&!in_array($query->connection->getDatabaseName(),['foodshare_laravel','foodshare_laravel_test'],true))throw new \RuntimeException('Connexion hors copie interdite.');});
  Gate::policy(\App\Models\Listing::class,\App\Policies\ListingPolicy::class);Gate::policy(\App\Models\Reservation::class,\App\Policies\ReservationPolicy::class);Gate::policy(\App\Models\BusinessProfile::class,\App\Policies\BusinessProfilePolicy::class);
 }
}