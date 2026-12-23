<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class ReferenceDataSeeder extends Seeder {
 public function run():void{if(!in_array(DB::connection()->getDatabaseName(),['foodshare_laravel','foodshare_laravel_test'],true))throw new \RuntimeException('Copie dédiée obligatoire.');$data=json_decode(file_get_contents(database_path('seeders/data/reference.json')),true,512,JSON_THROW_ON_ERROR);DB::transaction(function()use($data){foreach($data as $table=>$rows)if(DB::table($table)->count()===0)DB::table($table)->insert($rows);});}
}