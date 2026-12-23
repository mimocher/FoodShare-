<?php
declare(strict_types=1);
namespace App\Http\Controllers;
use App\Http\Requests\FoodShareRequest;
use PDO; use PDOException; use Throwable; use RuntimeException; use DomainException; use InvalidArgumentException; use LogicException; use DateTimeImmutable; use finfo; use Dompdf;

final class CommandesController extends Controller
{
 public function __invoke(FoodShareRequest $request)
 {
 $query=$request->query();$input=$request->post();$files=fs_uploaded_files($request);



$user=fsRequireRole('beneficiaire');$errors=[];
if($request->method()==='POST'){
 try{$request->assertValid();
  if(!fs_verify_csrf())throw new DomainException('Session expirée.');
  $id=(int)($input['id']??0);
  if(($input['action']??'')==='avis')fsRateDonor((int)$user['id'],$id,$input);
  elseif(($input['action']??'')==='annuler')fsCancelReservation($id,(int)$user['id']);
  else throw new InvalidArgumentException('Action inconnue.');
  fs_flash('success','Votre demande a été enregistrée.');fs_redirect('commandes.php');
 }catch(\Illuminate\Http\Exceptions\HttpResponseException $response){throw $response;}catch(Throwable $e){$errors[]=fsPublicError($e);}
}
$total=(int)fsOne('SELECT COUNT(*) n FROM fs_commandes WHERE beneficiaire_id=?',[$user['id']])['n'];
$pages=max(1,(int)ceil($total/12));$page=max(1,min($pages,(int)($query['page']??1)));$offset=($page-1)*12;
$rows=fsRows("SELECT c.*,o.titre,o.ville,p.nom_public,(SELECT id FROM fs_reviews WHERE commande_id=c.id AND author_id=c.beneficiaire_id) review_id FROM fs_commandes c JOIN fs_offres o ON o.id=c.offre_id LEFT JOIN fs_donor_profiles p ON p.user_id=o.offreur_id WHERE c.beneficiaire_id=? ORDER BY c.id DESC LIMIT 12 OFFSET $offset",[$user['id']]);

 return view('beneficiaire.commandes',get_defined_vars());
 }
}
