<?php
declare(strict_types=1);
namespace App\Http\Controllers;
use App\Http\Requests\FoodShareRequest;
use PDO; use PDOException; use Throwable; use RuntimeException; use DomainException; use InvalidArgumentException; use LogicException; use DateTimeImmutable; use finfo; use Dompdf;

final class OffresController extends Controller
{
 public function __invoke(FoodShareRequest $request)
 {
 $query=$request->query();$input=$request->post();$files=fs_uploaded_files($request);


$pageTitle = fs_t('Les offres près de chez vous');
$activePage = 'offres';
$filters=['q'=>is_string($query['q']??null)?$query['q']:'','location'=>is_string($query['city']??null)?$query['city']:'','donor'=>(int)($query['donor']??0)];
$catalogueError='';
try{$result=fsGetAvailableListings($filters,max(1,(int)($query['page']??1)),6);}catch(\Illuminate\Http\Exceptions\HttpResponseException $response){throw $response;}catch(Throwable $e){$result=['offers'=>[],'total'=>0,'pages'=>1,'page'=>1];$catalogueError=fsPublicError($e);}
$offers=$result['offers'];
$searchQuery = is_string($query['q'] ?? null) ? $query['q'] : '';
$searchCity = is_string($query['city'] ?? null) ? $query['city'] : '';

 return view('visiteur.offres',get_defined_vars());
 }
}
