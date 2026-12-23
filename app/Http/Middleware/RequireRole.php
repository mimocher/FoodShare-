<?php
namespace App\Http\Middleware;
use Closure;
class RequireRole { public function handle($request,Closure $next,string ...$roles){fsRequireRole($roles);$response=$next($request);$response->headers->set('Cache-Control','no-store, private');return $response;} }