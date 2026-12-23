<?php
declare(strict_types=1);
namespace App\Http\Controllers;
use App\Http\Requests\FoodShareRequest;
use PDO; use PDOException; use Throwable; use RuntimeException; use DomainException; use InvalidArgumentException; use LogicException; use DateTimeImmutable; use finfo; use Dompdf;

final class ConnexionController extends Controller
{
 public function __invoke(FoodShareRequest $request)
 {
 $query=$request->query();$input=$request->post();$files=fs_uploaded_files($request);



if($u=fs_current_user())fsRedirectByRole($u);
$errors=[];$email='';$databaseReady=fs_is_database_available();
if($request->method()==='POST'){
 $email=is_string($input['email']??null)?trim($input['email']):'';
 try{$request->assertValid();
  if(!fs_verify_csrf())throw new DomainException('Votre session a expiré. Réessayez.');
  $password=$input['password']??null;
  if(!is_string($password))throw new InvalidArgumentException('Mot de passe invalide.');
  $u=fsLoginUser($email,$password);fsRedirectByRole($u);
 }catch(\Illuminate\Http\Exceptions\HttpResponseException $response){throw $response;}catch(Throwable $e){$errors[]=fsPublicError($e);}
}
$pageTitle = fs_t('Connexion');
$activePage = 'connexion';

 return view('auth.connexion',get_defined_vars());
 }
}
