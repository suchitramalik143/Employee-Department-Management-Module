<?php

use App\Http\Controllers\Controller;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('admin.pages.list');
});



Route::resource('task', Controller::class, [
    'parameters' => ['task' => 'id'],
    'as' => 'admin',
]);
Route::resource('department', DepartmentController::class, [
    'parameters' => ['department' => 'id'],
]);
Route::resource('employees', EmployeeController::class, [
    'parameters' => ['employees' => 'id'],
]);

