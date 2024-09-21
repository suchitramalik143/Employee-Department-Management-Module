<?php

use App\Http\Controllers\Admin\SupportRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::group(['prefix' => 'admin'], function () {
    Route::get('/support-request', [SupportRequestController::class, 'index'])->name('admin.support.request');

});
