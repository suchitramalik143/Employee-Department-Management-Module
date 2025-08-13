<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

use App\Console\Commands\ImportLocationData;
use App\Console\Commands\ImportLocationsCommand;

Artisan::command('test:import', function () {
    $command = new ImportLocationData;
    $command->handle();
});