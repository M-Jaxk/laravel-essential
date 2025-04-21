<?php

arch()
    ->expect('App')
    ->toUseStrictTypes()
    ->toBeClass()
    ->toBeFinal()
    ->ignoring('App\Http\Controllers\Controller')
    ->not->toUse(['die', 'dd', 'dump']);


arch()
    ->expect('App\Models')
    ->toExtend('Illuminate\Database\Eloquent\Model')
    ->ignoring('App\Models\User');