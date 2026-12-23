<?php
namespace App\Models;
class Notification extends \Illuminate\Database\Eloquent\Model {protected $table='notifications';protected $primaryKey='id';public $timestamps=false;protected $casts=array (
  'id' => 'integer',
  'user_id' => 'integer',
  'lu' => 'boolean',
  'date' => 'datetime',
);protected $guarded=['id'];
public function user(){return $this->belongsTo(User::class,'user_id');}
}
