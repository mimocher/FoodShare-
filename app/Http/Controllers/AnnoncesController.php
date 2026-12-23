<?php
declare(strict_types=1);
namespace App\Http\Controllers;
use App\Http\Requests\FoodShareRequest;
use PDO; use PDOException; use Throwable; use RuntimeException; use DomainException; use InvalidArgumentException; use LogicException; use DateTimeImmutable; use finfo; use Dompdf;

final class AnnoncesController extends Controller
{
 public function __invoke(FoodShareRequest $request)
 {
 $query=$request->query();$input=$request->post();$files=fs_uploaded_files($request);



$user=fsRequireRole('offreur');fsDonorProfile($user);$errors=[];
if($request->method()==='POST'){
 try{$request->assertValid();if(!fs_verify_csrf())throw new DomainException('Session expirée.');fsListingStatus((int)($input['id']??0),(int)$user['id'],is_string($input['action']??null)?$input['action']:'');fs_flash('success','Annonce mise à jour.');fs_redirect('annonces.php');}
 catch(\Illuminate\Http\Exceptions\HttpResponseException $response){throw $response;}catch(Throwable $e){$errors[]=fsPublicError($e);}
}
$total=(int)fsOne('SELECT COUNT(*) n FROM fs_offres WHERE offreur_id=?',[$user['id']])['n'];$pages=max(1,(int)ceil($total/15));$page=max(1,min($pages,(int)($query['page']??1)));$offset=($page-1)*15;
$rows=fsRows("SELECT o.*,(SELECT COUNT(*) FROM fs_listing_views v WHERE v.offre_id=o.id) vues,(SELECT COUNT(*) FROM fs_commandes c WHERE c.offre_id=o.id) reservations FROM fs_offres o WHERE offreur_id=? ORDER BY id DESC LIMIT 15 OFFSET $offset",[$user['id']]);

 return view('donneur.annonces',get_defined_vars());
 }
}
