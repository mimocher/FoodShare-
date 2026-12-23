<?php
namespace App\Models;
class Allergen extends \Illuminate\Database\Eloquent\Model {protected $table='allergens';protected $primaryKey='id';public $timestamps=false;protected $casts=array (
  'id' => 'integer',
);protected $guarded=['id'];

}
