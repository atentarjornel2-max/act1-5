<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DeliveryFormController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/delivery-form', [DeliveryFormController::class, 'create']);
Route::post('/delivery-form', [DeliveryFormController::class, 'store']);
