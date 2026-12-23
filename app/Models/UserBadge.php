<?php
namespace App\Models;
class UserBadge extends \Illuminate\Database\Eloquent\Model {protected $table='user_badges';protected $primaryKey='id';public $timestamps=false;protected $casts=array (
  'id' => 'integer',
  'user_id' => 'integer',
  'badge_id' => 'integer',
  'date' => 'datetime',
);protected $guarded=['id'];
public function user(){return $this->belongsTo(User::class,'user_id');}public function badge(){return $this->belongsTo(Badge::class,'badge_id');}
}
