<?php

use Illuminate\\Support\\Facades\\Artisan;

Artisan::command('mathia:health', function () {
    $this->info('Math IA API ready');
})->purpose('Check Math IA API installation');
