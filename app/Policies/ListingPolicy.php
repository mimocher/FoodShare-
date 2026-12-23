<?php
namespace App\Policies;
use App\Models\User;use App\Models\Listing;
class ListingPolicy {public function update(User $user,Listing $listing):bool{return $user->statut==='actif'&&$user->legacyRole()==='offreur'&&(int)$listing->donor_id===(int)$user->id;}}