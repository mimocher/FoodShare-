<?php
namespace App\Models;
class Reservation extends \Illuminate\Database\Eloquent\Model {protected $table='reservations';protected $primaryKey='id';public $timestamps=false;protected $casts=array (
  'id' => 'integer',
  'listing_id' => 'integer',
  'beneficiary_id' => 'integer',
  'quantite' => 'decimal:2',
  'date_creation' => 'datetime',
  'date_retrait' => 'datetime',
  'retrait_debut' => 'datetime',
  'retrait_fin' => 'datetime',
  'prix_unitaire' => 'decimal:2',
  'montant_total' => 'decimal:2',
  'cash_received_at' => 'datetime',
  'updated_at' => 'datetime',
);protected $guarded=['id'];
public function listing(){return $this->belongsTo(Listing::class,'listing_id');}public function beneficiary(){return $this->belongsTo(User::class,'beneficiary_id');}public function history(){return $this->hasMany(ReservationHistory::class,'reservation_id');}public function reviews(){return $this->hasMany(Review::class,'reservation_id');}public function messages(){return $this->hasMany(Message::class,'reservation_id');}
}
