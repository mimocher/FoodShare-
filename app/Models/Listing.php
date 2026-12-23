<?php
namespace App\Models;
class Listing extends \Illuminate\Database\Eloquent\Model {protected $table='listings';protected $primaryKey='id';public $timestamps=false;protected $casts=array (
  'id' => 'integer',
  'donor_id' => 'integer',
  'category_id' => 'integer',
  'quantite' => 'decimal:2',
  'quantite_disponible' => 'decimal:2',
  'max_reservations' => 'integer',
  'dlc' => 'datetime',
  'retrait_debut' => 'datetime',
  'retrait_fin' => 'datetime',
  'regimes' => 'array',
  'archived' => 'boolean',
  'updated_at' => 'datetime',
  'lat' => 'decimal:8',
  'lng' => 'decimal:8',
  'en_pause' => 'boolean',
  'certifie_consommable' => 'boolean',
  'date_creation' => 'datetime',
  'prix' => 'decimal:2',
  'date_preparation' => 'datetime',
  'disponible_debut' => 'datetime',
  'disponible_fin' => 'datetime',
  'published_at' => 'datetime',
  'validation_manuelle' => 'boolean',
);protected $guarded=['id'];
public function donor(){return $this->belongsTo(User::class,'donor_id');}public function category(){return $this->belongsTo(Category::class,'category_id');}public function reservations(){return $this->hasMany(Reservation::class,'listing_id');}public function photos(){return $this->hasMany(ListingPhoto::class,'listing_id')->orderBy('ordre');}public function allergens(){return $this->belongsToMany(Allergen::class,'listing_allergens','listing_id','allergen_id');}
}
