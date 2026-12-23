<?php
declare(strict_types=1);
namespace App\Http\Controllers;
use App\Http\Requests\FoodShareRequest;
use PDO; use PDOException; use Throwable; use RuntimeException; use DomainException; use InvalidArgumentException; use LogicException; use DateTimeImmutable; use finfo; use Dompdf;

final class InscriptionController extends Controller
{
 public function __invoke(FoodShareRequest $request)
 {
 $query=$request->query();$input=$request->post();$files=fs_uploaded_files($request);



if($u=fs_current_user())fsRedirectByRole($u);
$errors=[];$databaseReady=fs_is_database_available();$profilesReady=true;
$values=['prenom'=>'','nom'=>'','email'=>'','role'=>'beneficiaire','ville'=>'','telephone'=>''];
if($request->method()==='POST'){
 foreach($values as $k=>$default)$values[$k]=is_string($input[$k]??null)?trim($input[$k]):$default;
 try{$request->assertValid();
  if(!fs_verify_csrf())throw new DomainException('Votre session a expiré. Réessayez.');
  $u=fsRegisterUser($input);fs_login_user($u);
  fs_flash('success','Votre compte a été créé. Bienvenue sur FoodShare !');fsRedirectByRole($u);
 }catch(\Illuminate\Http\Exceptions\HttpResponseException $response){throw $response;}catch(Throwable $e){$errors[]=fsPublicError($e);}
}
$pageTitle = fs_t('Inscription');
$activePage = 'inscription';

 return view('auth.inscription',get_defined_vars());
 }
}
