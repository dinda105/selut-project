<?php

use App\Http\Controllers\EmployeeController;

Route::get('/', [EmployeeController::class , 'dashboard']);
Route::get('/employees', [EmployeeController::class , 'index']);
Route::post('/employee', [EmployeeController::class , 'store']);
Route::put('/employee/{id}', [EmployeeController::class , 'update']);
Route::delete('/employee/{id}', [EmployeeController::class , 'destroy']);