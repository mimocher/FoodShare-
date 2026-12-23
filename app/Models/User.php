<?php
namespace App\Models;
class User extends \Illuminate\Foundation\Auth\User {protected $table='users';protected $primaryKey='id';public $timestamps=false;protected $casts=array (
  'id' => 'integer',
  'lat' => 'decimal:8',
  'lng' => 'decimal:8',
  'rayon_action_km' => 'integer',
  'score_confiance' => 'decimal:2',
  'allergenes_evites' => 'array',
  'auth_version' => 'integer',
  'updated_at' => 'datetime',
  'date_inscription' => 'datetime',
  'date_derniere_connexion' => 'datetime',
  'is_demo' => 'boolean',
);protected $hidden=['mot_de_passe','token_activation'];protected $guarded=['id','role','statut','auth_version'];public function getAuthPasswordName(){return 'mot_de_passe';}public function getRememberTokenName(){return '';}public function legacyRole():string{return match($this->role){'donneur_particulier','donneur_pro'=>'offreur','admin'=>'administrateur',default=>$this->role};}
public function listings(){return $this->hasMany(Listing::class,'donor_id');}public function reservations(){return $this->hasMany(Reservation::class,'beneficiary_id');}public function businessProfile(){return $this->hasOne(BusinessProfile::class,'user_id');}public function favorites(){return $this->hasMany(Favorite::class,'user_id');}public function reviewsReceived(){return $this->hasMany(Review::class,'cible_id');}
}
