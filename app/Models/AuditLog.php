<?php
namespace App\Models;
class AuditLog extends \Illuminate\Database\Eloquent\Model {protected $table='audit_logs';protected $primaryKey='id';public $timestamps=false;protected $casts=array (
  'id' => 'integer',
  'user_id' => 'integer',
  'date' => 'datetime',
);protected $guarded=['id'];

}
