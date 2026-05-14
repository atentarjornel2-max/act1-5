<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CapsuleController;

Route::get('/', function () {
    return redirect()->route('capsules.index');
});

Route::resource('capsules', CapsuleController::class);
