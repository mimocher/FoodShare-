<?php
namespace App\Models;
class ListingAllergen extends \Illuminate\Database\Eloquent\Model {protected $table='listing_allergens';protected $primaryKey='listing_id';public $timestamps=false;protected $casts=array (
  'listing_id' => 'integer',
  'allergen_id' => 'integer',
);protected $guarded=['id'];public $incrementing=false;public function save(array $options=[]){throw new \LogicException('Utiliser Listing::allergens() pour cette clé composite.');}public function delete(){throw new \LogicException('Utiliser la relation pivot.');}

}
