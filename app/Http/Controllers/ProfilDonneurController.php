<?php
declare(strict_types=1);
namespace App\Http\Controllers;
use App\Http\Requests\FoodShareRequest;
use PDO; use PDOException; use Throwable; use RuntimeException; use DomainException; use InvalidArgumentException; use LogicException; use DateTimeImmutable; use finfo; use Dompdf;

final class ProfilDonneurController extends Controller
{
 public function __invoke(FoodShareRequest $request)
 {
 $query=$request->query();$input=$request->post();$files=fs_uploaded_files($request);



$user=fsRequireRole('offreur');$errors=[];
$p=fsOne('SELECT * FROM fs_donor_profiles WHERE user_id=?',[$user['id']]);
$personal=fsOne('SELECT * FROM fs_user_profiles WHERE user_id=?',[$user['id']])??[];
$values=$p??['nom_public'=>$user['prenom'].' '.$user['nom'],'etablissement'=>$user['type_offreur']==='particulier'?'particulier':'commerce','description'=>'','ville'=>$personal['ville']??'','adresse'=>'','telephone'=>$personal['telephone']??'','latitude'=>'','longitude'=>'','identifiant_pro'=>''];
if($request->method()==='POST'){
 $values=array_merge($values,array_intersect_key($input,$values));
 try{$request->assertValid();
  if(!fs_verify_csrf())throw new DomainException('Session expirée.');
  fsCreateDonorProfile((int)$user['id'],$input,$files);fs_flash('success','Profil enregistré. Les professionnels attendent la validation de l’équipe avant publication.');fs_redirect('donneur.php');
 }catch(\Illuminate\Http\Exceptions\HttpResponseException $response){throw $response;}catch(Throwable $e){$errors[]=fsPublicError($e);}
}

 return view('donneur.profil-donneur',get_defined_vars());
 }
}
