<?php
namespace App\Models;
class ReservationHistory extends \Illuminate\Database\Eloquent\Model {protected $table='reservation_history';protected $primaryKey='id';public $timestamps=false;protected $casts=array (
  'id' => 'integer',
  'reservation_id' => 'integer',
  'date' => 'datetime',
  'actor_id' => 'integer',
);protected $guarded=['id'];
public function reservation(){return $this->belongsTo(Reservation::class,'reservation_id');}public function actor(){return $this->belongsTo(User::class,'actor_id');}
}
