<?php
declare(strict_types=1);
namespace App\Http\Controllers;
use App\Http\Requests\FoodShareRequest;
use PDO; use PDOException; use Throwable; use RuntimeException; use DomainException; use InvalidArgumentException; use LogicException; use DateTimeImmutable; use finfo; use Dompdf;

final class RetraitController extends Controller
{
 public function __invoke(FoodShareRequest $request)
 {
 $query=$request->query();$input=$request->post();$files=fs_uploaded_files($request);



$user=fsRequireRole('offreur');fsDonorProfile($user);$errors=[];
if($request->method()==='POST'){
 try{$request->assertValid();
  if(!fs_verify_csrf())throw new DomainException('Session expirée.');
  $id=fsValidatePickup((int)$user['id'],fsTextInput($input,'code',32),($input['remise']??'')==='1',($input['especes']??'')==='1');
  fs_flash('success','Retrait FS-'.$id.' confirmé. Les statistiques ont été actualisées.');fs_redirect('reservations-donneur.php');
 }catch(\Illuminate\Http\Exceptions\HttpResponseException $response){throw $response;}catch(Throwable $e){$errors[]=fsPublicError($e);}
}

 return view('donneur.retrait',get_defined_vars());
 }
}
