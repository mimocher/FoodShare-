<?php
declare(strict_types=1);
namespace App\Http\Controllers;
use App\Http\Requests\FoodShareRequest;
use PDO; use PDOException; use Throwable; use RuntimeException; use DomainException; use InvalidArgumentException; use LogicException; use DateTimeImmutable; use finfo; use Dompdf;

final class AdminController extends Controller
{
 public function __invoke(FoodShareRequest $request)
 {
 $query=$request->query();$input=$request->post();$files=fs_uploaded_files($request);



$user=fsRequireRole('administrateur');$errors=[];
if($request->method()==='POST'){
 try{$request->assertValid();
  if(!fs_verify_csrf())throw new DomainException('Session expirée.');
  $action=$input['action']??'';
  if($action==='verification')fsValidateProfessional((int)$user['id'],(int)($input['donor_id']??0),fsTextInput($input,'decision',20),fsTextInput($input,'motif',500,false));
  elseif($action==='categorie'){
   $name=fsTextInput($input,'nom',100);$slug=fsTextInput($input,'slug',100);
   if(!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/',$slug))throw new InvalidArgumentException('Identifiant de catégorie invalide.');
   $id=(int)($input['categorie_id']??0);
   if($id)fsExec('UPDATE categories SET nom=?,slug=? WHERE id=?',[$name,$slug,$id]);
   else fsExec("INSERT INTO categories(nom,slug,icone) VALUES(?,?,'utensils')",[$name,$slug]);
  }elseif($action==='statut'){
   $id=(int)($input['user_id']??0);$status=$input['statut']??'';
   if(!in_array($status,['actif','suspendu'],true))throw new InvalidArgumentException('Statut invalide.');
   if(!fsExec("UPDATE users SET statut=? WHERE id=? AND role<>'admin'",[$status,$id]))throw new DomainException('Compte non modifié ou protégé.');
  }else throw new InvalidArgumentException('Action inconnue.');
  fs_flash('success','Modification enregistrée.');fs_redirect('admin.php');
 }catch(\Illuminate\Http\Exceptions\HttpResponseException $response){throw $response;}catch(Throwable $e){$errors[]=fsPublicError($e);}
}
$page=max(1,(int)($query['page']??1));$offset=($page-1)*25;
$professionals=fsRows("SELECT p.*,u.email,u.statut FROM fs_donor_profiles p JOIN fs_users u ON u.id=p.user_id WHERE u.type_offreur<>'particulier' ORDER BY CASE WHEN p.verification='en_attente' THEN 0 ELSE 1 END,p.configured_at DESC LIMIT 25 OFFSET $offset");
$prosTotal=(int)fsOne("SELECT COUNT(*) n FROM fs_donor_profiles p JOIN fs_users u ON u.id=p.user_id WHERE u.type_offreur<>'particulier'")['n'];

 return view('admin.admin',get_defined_vars());
 }
}
