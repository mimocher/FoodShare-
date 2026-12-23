<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up():void{
  $db=DB::connection($this->getConnection());$name=$db->getDatabaseName();if(!in_array($name,['foodshare_laravel','foodshare_laravel_test'],true))throw new RuntimeException('Base non autorisée.');
  $tables=json_decode(file_get_contents(database_path('schema/baseline-tables.json')),true,512,JSON_THROW_ON_ERROR);
  foreach($tables as $table=>$ddl){if(!$db->getSchemaBuilder()->hasTable($table))throw new RuntimeException('Copie incomplète : '.$table);$actual=$db->selectOne('SHOW CREATE TABLE `'.$table.'`');$actual=(array)$actual;$normalize=static fn($s)=>str_replace(' CHARACTER SET utf8mb4','',preg_replace('/ AUTO_INCREMENT=\d+/','',$s));if($normalize($actual['Create Table'])!==$normalize($ddl))throw new RuntimeException('Schéma divergent : '.$table);}
  foreach(json_decode(file_get_contents(database_path('schema/baseline-views.json')),true) as $view=>$sql){$definition=$db->selectOne('SELECT VIEW_DEFINITION FROM information_schema.VIEWS WHERE TABLE_SCHEMA=? AND TABLE_NAME=?',[$name,$view]);if(!$definition||!$definition->VIEW_DEFINITION)throw new RuntimeException('Vue absente ou illisible : '.$view);$normalize=static fn($s)=>str_replace(['`foodshare`.','`'.$name.'`.'], '',$s);if($normalize($definition->VIEW_DEFINITION)!==$normalize($sql))throw new RuntimeException('Vue divergente : '.$view);}
 }
 public function down():void{throw new RuntimeException('Baseline non destructive : aucun rollback de tables FoodShare.');}
};