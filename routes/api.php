<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\EmployeeController;

Route::prefix('employees')->controller(EmployeeController::class)->group(function() {
    Route::get('/', 'index');
    Route::get('/{id}', 'show');
    Route::get('/{id}/generate-contract', 'generateContract');
    Route::post('/', 'store');
    Route::put('/{id}', 'update');
    Route::delete('/', 'destroy');
});
