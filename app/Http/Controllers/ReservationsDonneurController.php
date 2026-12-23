<?php
declare(strict_types=1);
namespace App\Http\Controllers;
use App\Http\Requests\FoodShareRequest;
use PDO; use PDOException; use Throwable; use RuntimeException; use DomainException; use InvalidArgumentException; use LogicException; use DateTimeImmutable; use finfo; use Dompdf;

final class ReservationsDonneurController extends Controller
{
 public function __invoke(FoodShareRequest $request)
 {
 $query=$request->query();$input=$request->post();$files=fs_uploaded_files($request);



$user=fsRequireRole('offreur');fsDonorProfile($user);$errors=[];
if($request->method()==='POST'){
 try{$request->assertValid();if(!fs_verify_csrf())throw new DomainException('Session expirée.');fsChangeReservation((int)($input['id']??0),(int)$user['id'],is_string($input['action']??null)?$input['action']:'',fsTextInput($input,'motif',500,false));fs_flash('success','Réservation mise à jour.');fs_redirect('reservations-donneur.php');}
 catch(\Illuminate\Http\Exceptions\HttpResponseException $response){throw $response;}catch(Throwable $e){$errors[]=fsPublicError($e);}
}
$where='o.offreur_id=?';$args=[$user['id']];$id=(int)($query['offre_id']??0);
if($id){$where.=' AND o.id=?';$args[]=$id;}
$total=(int)fsOne("SELECT COUNT(*) n FROM fs_commandes c JOIN fs_offres o ON o.id=c.offre_id WHERE $where",$args)['n'];
$pages=max(1,(int)ceil($total/15));$page=max(1,min($pages,(int)($query['page']??1)));$offset=($page-1)*15;
$rows=fsRows("SELECT c.*,o.titre,u.prenom,u.nom FROM fs_commandes c JOIN fs_offres o ON o.id=c.offre_id JOIN fs_users u ON u.id=c.beneficiaire_id WHERE $where ORDER BY c.id DESC LIMIT 15 OFFSET $offset",$args);

 return view('donneur.reservations-donneur',get_defined_vars());
 }
}
