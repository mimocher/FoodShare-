<?php
namespace App\Models;
class Report extends \Illuminate\Database\Eloquent\Model {protected $table='reports';protected $primaryKey='id';public $timestamps=false;protected $casts=array (
  'id' => 'integer',
  'auteur_id' => 'integer',
  'cible_id' => 'integer',
  'moderateur_id' => 'integer',
  'date' => 'datetime',
);protected $guarded=['id'];

}
