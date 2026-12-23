<?php
namespace App\Models;
class Favorite extends \Illuminate\Database\Eloquent\Model {protected $table='favorites';protected $primaryKey='id';public $timestamps=false;protected $casts=array (
  'id' => 'integer',
  'user_id' => 'integer',
  'listing_id' => 'integer',
  'donor_id' => 'integer',
  'date' => 'datetime',
);protected $guarded=['id'];
public function user(){return $this->belongsTo(User::class,'user_id');}public function listing(){return $this->belongsTo(Listing::class,'listing_id');}public function donor(){return $this->belongsTo(User::class,'donor_id');}
}
