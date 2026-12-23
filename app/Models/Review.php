<?php
namespace App\Models;
class Review extends \Illuminate\Database\Eloquent\Model {protected $table='reviews';protected $primaryKey='id';public $timestamps=false;protected $casts=array (
  'id' => 'integer',
  'reservation_id' => 'integer',
  'auteur_id' => 'integer',
  'cible_id' => 'integer',
  'note' => 'boolean',
  'qualite_produit' => 'boolean',
  'ponctualite' => 'boolean',
  'courtoisie' => 'boolean',
  'date' => 'datetime',
  'conformite' => 'boolean',
);protected $guarded=['id'];
public function reservation(){return $this->belongsTo(Reservation::class,'reservation_id');}public function author(){return $this->belongsTo(User::class,'auteur_id');}public function donor(){return $this->belongsTo(User::class,'cible_id');}
}
