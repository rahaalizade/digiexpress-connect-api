<?php

use App\Jobs\ProcessUpdateCandoJobs;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();


Artisan::command('cando', function (){
    $candoJob = new ProcessUpdateCandoJobs();
    Log::debug("Cando job Ran");
    return $candoJob->handle();
})->purpose('Update the Cando jobs');

Schedule::command("cando")->everyTwoHours();
