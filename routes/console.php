<?php
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
Artisan::command('foodshare:expire',function(){ $n=fsExpireReservations();$this->info($n.' réservations expirées.');})->purpose('Expire les réservations sur la copie FoodShare');
Schedule::command('foodshare:expire')->everyFiveMinutes()->withoutOverlapping();