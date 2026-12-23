<?php
declare(strict_types=1);
namespace App\Http\Controllers;
use App\Http\Requests\FoodShareRequest;
use PDO; use PDOException; use Throwable; use RuntimeException; use DomainException; use InvalidArgumentException; use LogicException; use DateTimeImmutable; use finfo; use Dompdf;

final class StatistiquesController extends Controller
{
 public function __invoke(FoodShareRequest $request)
 {
 $query=$request->query();$input=$request->post();$files=fs_uploaded_files($request);



$user=fsRequireRole('offreur');fsDonorProfile($user);$errors=[];
try{[$from,$to]=fsReportPeriod($query);}catch(\Illuminate\Http\Exceptions\HttpResponseException $response){throw $response;}catch(Throwable $e){$errors[]=fsPublicError($e);[$from,$to]=fsReportPeriod([]);}
$stats=fsGetDonorStatistics((int)$user['id'],$from,$to);

 return view('donneur.statistiques',get_defined_vars());
 }
}
