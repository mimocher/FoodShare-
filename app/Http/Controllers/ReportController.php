<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
final class ReportController extends Controller {
 public function __invoke(Request $request){$user=fsRequireRole('offreur');try{[$from,$to]=fsReportPeriod($request->query());$bytes=fsGenerateDonorPdfReport((int)$user['id'],$from,$to);return response($bytes,200,['Content-Type'=>'application/pdf','Content-Disposition'=>'attachment; filename="FoodShare-rapport.pdf"','Content-Length'=>strlen($bytes),'Cache-Control'=>'no-store, private']);}catch(\Throwable $e){return response(fsPublicError($e),422,['Content-Type'=>'text/plain; charset=utf-8']);}}
}