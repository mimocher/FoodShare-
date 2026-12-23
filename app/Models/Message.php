<?php
namespace App\Models;
class Message extends \Illuminate\Database\Eloquent\Model {protected $table='messages';protected $primaryKey='id';public $timestamps=false;protected $casts=array (
  'id' => 'integer',
  'reservation_id' => 'integer',
  'sender_id' => 'integer',
  'lu' => 'boolean',
  'date' => 'datetime',
);protected $guarded=['id'];
public function reservation(){return $this->belongsTo(Reservation::class,'reservation_id');}public function sender(){return $this->belongsTo(User::class,'sender_id');}
}
