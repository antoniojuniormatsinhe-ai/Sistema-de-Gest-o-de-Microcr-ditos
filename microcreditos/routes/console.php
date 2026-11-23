<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Schedule::command('emprestimos:aplicar-juros')->daily();



Schedule::command('loans:update-penalties')->dailyAt('00:00');

Schedule::command('whatsapp:send-loan-reminders')
    ->dailyAt('08:00')
    ->timezone('Africa/Maputo')
    ->withoutOverlapping();