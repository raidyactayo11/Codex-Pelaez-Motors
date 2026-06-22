<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('pelaez:ready', function () {
    $this->info('PELAEZ MOTORS S.A.C. listo.');
})->purpose('Verifica que la consola del sistema responda');
