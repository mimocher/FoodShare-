<?php
namespace App\Models;
class Badge extends \Illuminate\Database\Eloquent\Model {protected $table='badges';protected $primaryKey='id';public $timestamps=false;protected $casts=array (
  'id' => 'integer',
);protected $guarded=['id'];

}
