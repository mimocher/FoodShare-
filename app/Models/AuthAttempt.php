<?php
namespace App\Models;
class AuthAttempt extends \Illuminate\Database\Eloquent\Model {protected $table='auth_attempts';protected $primaryKey='attempt_key';public $timestamps=false;protected $casts=array (
  'failures' => 'integer',
  'window_start' => 'datetime',
);protected $guarded=['id'];public $incrementing=false;protected $keyType='string';

}
