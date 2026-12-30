<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about:parking', function () {
    $this->line('Smart Parking Platform');
})->purpose('Display application information');
