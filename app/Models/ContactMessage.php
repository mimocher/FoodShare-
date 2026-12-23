<?php
namespace App\Models;
class ContactMessage extends \Illuminate\Database\Eloquent\Model {protected $table='contact_messages';protected $primaryKey='id';public $timestamps=false;protected $casts=array (
  'id' => 'integer',
  'user_id' => 'integer',
  'created_at' => 'datetime',
);protected $guarded=['id'];
public function user(){return $this->belongsTo(User::class,'user_id');}
}
