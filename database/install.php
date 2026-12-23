<?php
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}require dirname(__DIR__).'/vendor/autoload.php';$app=require dirname(__DIR__).'/bootstrap/app.php';$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();$status=\Illuminate\Support\Facades\Artisan::call('migrate',['--database'=>'maintenance','--force'=>true]);echo \Illuminate\Support\Facades\Artisan::output();exit($status);
