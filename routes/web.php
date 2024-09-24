<?php

use App\Http\Controllers\Admin\NodeController;
use App\Http\Controllers\Admin\SupportRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::group(['prefix' => 'admin'], function () {
    Route::get('/list', [SupportRequestController::class, 'list'])->name('admin.list');
    Route::get('/support-request', [SupportRequestController::class, 'index'])->name('admin.support.request');
    Route::get('/nodes-location', [NodeController::class, 'index'])->name('admin.node.location');
});
