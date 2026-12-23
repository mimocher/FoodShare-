<?php
declare(strict_types=1);
namespace App\Http\Controllers;
use App\Http\Requests\FoodShareRequest;
use PDO; use PDOException; use Throwable; use RuntimeException; use DomainException; use InvalidArgumentException; use LogicException; use DateTimeImmutable; use finfo; use Dompdf;

final class ProfilController extends Controller
{
 public function __invoke(FoodShareRequest $request)
 {
 $query=$request->query();$input=$request->post();$files=fs_uploaded_files($request);



$user=fsRequireRole(['beneficiaire','offreur','administrateur']);$errors=[];
$values=array_merge($user,fsOne('SELECT * FROM fs_user_profiles WHERE user_id=?',[$user['id']])??[]);
if($request->method()==='POST'){
 $values=array_merge($values,array_intersect_key($input,$values));
 try{$request->assertValid();if(!fs_verify_csrf())throw new DomainException('Session expirée.');fsUpdateUserProfile((int)$user['id'],$input,$files);fs_flash('success','Profil personnel enregistré.');fs_redirect('profil.php');}
 catch(\Illuminate\Http\Exceptions\HttpResponseException $response){throw $response;}catch(Throwable $e){$errors[]=fsPublicError($e);}
}
$count=fsOne("SELECT COUNT(*) total,COALESCE(SUM(statut='recuperee'),0) picked FROM fs_commandes WHERE beneficiaire_id=?",[$user['id']]);

 return view('compte.profil',get_defined_vars());
 }
}
