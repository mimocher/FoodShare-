<?php
namespace App\Models;
class ListingView extends \Illuminate\Database\Eloquent\Model {protected $table='listing_views';protected $primaryKey='id';public $timestamps=false;protected $casts=array (
  'listing_id' => 'integer',
  'jour' => 'datetime',
  'beneficiaire' => 'boolean',
);protected $guarded=['id'];
public function listing(){return $this->belongsTo(Listing::class,'listing_id');}
}
