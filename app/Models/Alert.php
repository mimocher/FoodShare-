<?php
namespace App\Models;
class Alert extends \Illuminate\Database\Eloquent\Model {protected $table='alerts';protected $primaryKey='id';public $timestamps=false;protected $casts=array (
  'id' => 'integer',
  'user_id' => 'integer',
  'category_id' => 'integer',
  'rayon_km' => 'integer',
  'active' => 'boolean',
);protected $guarded=['id'];

}
