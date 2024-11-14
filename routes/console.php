<?php

use App\Jobs\ProcessUpdateCandoJobs;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();


Artisan::command('cando', function (){
    $candoJob = new ProcessUpdateCandoJobs();
    return $candoJob->handle();
})->purpose('Update the Cando jobs')->everyThirtySeconds();
