<?php
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Session\TokenMismatchException;
return Application::configure(basePath:dirname(__DIR__))
 ->withRouting(web:__DIR__.'/../routes/web.php',commands:__DIR__.'/../routes/console.php',health:'/up')
 ->withMiddleware(function(Middleware $middleware):void{
  $middleware->remove([\Illuminate\Foundation\Http\Middleware\TrimStrings::class,\Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class]);
  $middleware->web(replace:[\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class=>\App\Http\Middleware\FoodShareCsrf::class]);
  $middleware->alias(['role'=>\App\Http\Middleware\RequireRole::class]);
  $middleware->append(\App\Http\Middleware\SecurityHeaders::class);
 })
 ->withExceptions(function(Exceptions $exceptions):void{
  $exceptions->render(function(TokenMismatchException $e,\Illuminate\Http\Request $request){return $request->expectsJson()?response()->json(['error'=>'Session expirée.'],403):response('Votre session a expiré. Réessayez.',403);});
  $exceptions->render(function(\Symfony\Component\HttpKernel\Exception\HttpException $e,\Illuminate\Http\Request $request){if($e->getStatusCode()===419)return $request->expectsJson()?response()->json(['error'=>'Session expirée.'],403):response('Votre session a expiré. Réessayez.',403);});
 })->create();