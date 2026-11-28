<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PhongBanController;



Route::get('/phong-ban', [PhongBanController::class, 'index'])
    ->middleware([
        'CheckPermission:NS_021',
        'CheckScope:NS_021',
    ])
    ->name('phong_ban.index');


Route::get('/phong-ban-index-show', [PhongBanController::class, 'show'])
    ->middleware([
        'CheckPermission:NS_022',
        'CheckScope:NS_022',
    ])
    ->name('phong_ban.index_show');