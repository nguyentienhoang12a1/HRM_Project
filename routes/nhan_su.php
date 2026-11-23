<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NhanSuController;



Route::get('/nhan-su', [NhanSuController::class, 'index'])
    ->middleware([
        'CheckPermission:NS_012',
        'CheckScope:NS_012',
    ])
    ->name('nhan_su.index');