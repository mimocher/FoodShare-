<?php
namespace App\Models;
class VerificationHistory extends \Illuminate\Database\Eloquent\Model {protected $table='verification_history';protected $primaryKey='id';public $timestamps=false;protected $casts=array (
  'donor_id' => 'integer',
  'admin_id' => 'integer',
  'created_at' => 'datetime',
);protected $guarded=['id'];
public function donor(){return $this->belongsTo(User::class,'donor_id');}public function admin(){return $this->belongsTo(User::class,'admin_id');}
}
