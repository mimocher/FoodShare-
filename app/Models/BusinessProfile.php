<?php
namespace App\Models;
class BusinessProfile extends \Illuminate\Database\Eloquent\Model {protected $table='business_profiles';protected $primaryKey='id';public $timestamps=false;protected $casts=array (
  'id' => 'integer',
  'user_id' => 'integer',
  'date_soumission' => 'datetime',
  'date_validation' => 'datetime',
  'latitude' => 'decimal:8',
  'longitude' => 'decimal:8',
);protected $guarded=['id'];
public function user(){return $this->belongsTo(User::class,'user_id');}
}
