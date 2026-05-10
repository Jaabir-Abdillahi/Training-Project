<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


//Remittance Routes
use App\Http\Controllers\RemittanceController;
Route::get('/remittances', [RemittanceController::class, 'index']);
Route::get('/remittance/create', [RemittanceController::class, 'create']);
Route::post('/remittance/store', [RemittanceController::class, 'store']);
Route::get('/remittance/edit/{id}', [RemittanceController::class, 'edit']);
Route::post('/remittance/update', [RemittanceController::class, 'update']);
Route::get('/remittance/delete/{id}', [RemittanceController::class, 'delete']);
Route::get('/remittance/view/{id}', [RemittanceController::class, 'view']);


//Server AJAX Routes
use App\Http\Controllers\ServerController;
Route::get('/servers', [ServerController::class, 'index']);
Route::post('/server/store', [ServerController::class, 'store']);
Route::post('/server/update', [ServerController::class, 'update']);
Route::get('/server/edit/{id}', [ServerController::class, 'edit']);
Route::get('/server/delete/{id}', [ServerController::class, 'delete']);
Route::get('/server/list', [ServerController::class, 'list']);
