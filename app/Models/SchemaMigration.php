<?php
namespace App\Models;
class SchemaMigration extends \Illuminate\Database\Eloquent\Model {protected $table='schema_migrations';protected $primaryKey='version';public $timestamps=false;protected $casts=array (
  'applied_at' => 'datetime',
);protected $guarded=['id'];public $incrementing=false;protected $keyType='string';

}
