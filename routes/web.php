<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IncidentController;

Route::get('/', [IncidentController::class, 'index']);

Route::get('/create', function () {
    return view('create');
});

Route::post('/store', [IncidentController::class, 'store']);

Route::get('/delete/{id}', [IncidentController::class, 'delete']);

Route::get('/edit/{id}', [IncidentController::class, 'edit']);

Route::post('/update/{id}', [IncidentController::class, 'update']);