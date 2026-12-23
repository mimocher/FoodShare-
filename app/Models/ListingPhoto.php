<?php
namespace App\Models;
class ListingPhoto extends \Illuminate\Database\Eloquent\Model {protected $table='listing_photos';protected $primaryKey='id';public $timestamps=false;protected $casts=array (
  'id' => 'integer',
  'listing_id' => 'integer',
  'ordre' => 'integer',
);protected $guarded=['id'];
public function listing(){return $this->belongsTo(Listing::class,'listing_id');}
}
