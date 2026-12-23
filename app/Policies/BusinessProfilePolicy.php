<?php
namespace App\Policies;
use App\Models\User;use App\Models\BusinessProfile;
class BusinessProfilePolicy {public function downloadProof(User $user,BusinessProfile $profile):bool{return $user->statut==='actif'&&$user->legacyRole()==='administrateur';}}