<?php
namespace App\Policies;
use App\Models\User;use App\Models\Reservation;
class ReservationPolicy {public function view(User $user,Reservation $reservation):bool{return $user->statut==='actif'&&((int)$reservation->beneficiary_id===(int)$user->id||(int)$reservation->listing->donor_id===(int)$user->id);}public function cancel(User $user,Reservation $reservation):bool{return $user->statut==='actif'&&$user->legacyRole()==='beneficiaire'&&(int)$reservation->beneficiary_id===(int)$user->id;}}