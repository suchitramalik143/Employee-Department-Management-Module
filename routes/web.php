<?php

use App\Http\Controllers\Admin\CurrencyController;
use App\Http\Controllers\Admin\MaterialController;
use App\Http\Controllers\Admin\NodeController;
use App\Http\Controllers\Admin\SizeChartController;
use App\Http\Controllers\Admin\SupportRequestController;
use App\Http\Controllers\Terriano\SupportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::group(['prefix' => 'admin'], function () {
    Route::get('/list', [SupportRequestController::class, 'list'])->name('admin.list');
    Route::get('/support-request', [SupportRequestController::class, 'index'])->name('admin.support.request');
    Route::get('/nodes-location', [NodeController::class, 'index'])->name('admin.node.location');
});

// terriano
Route::group(['prefix' => 'support'], function () {
    Route::get('/faq', [SupportController::class, 'faq'])->name('support.faq');
    Route::get('/about-us', [SupportController::class, 'aboutUs'])->name('support.about.us');
    Route::get('/contact-us', [SupportController::class, 'contactUs'])->name('support.contact.us');

});
// size chart

Route::group(['prefix' => 'size-charts'], function () {
    Route::get('/', [SizeChartController::class, 'index'])->name('size.chart');
    Route::post('/create', [SizeChartController::class, 'store'])->name('store.size.chart');
    Route::get('/edit/{id}', [SizeChartController::class, 'edit'])->name('edit.size.chart');
    Route::post('/update/{id}', [SizeChartController::class, 'update'])->name('update.size.chart');
    Route::post('/delete/{id}', [SizeChartController::class, 'delete'])->name('delete.size.chart');

});
// currency
Route::group(['prefix' => 'currency'], function () {
    Route::get('/', [CurrencyController::class, 'index'])->name('currency');
    Route::post('/create', [CurrencyController::class, 'store'])->name('store.currency');
    Route::get('/edit/{id}', [CurrencyController::class, 'edit'])->name('edit.currency');
    Route::post('/update/{id}', [CurrencyController::class, 'update'])->name('update.currency');
    Route::delete('/delete/{id}', [CurrencyController::class, 'delete'])->name('delete.currency');
});
//materials
Route::group(['prefix' => 'materials'], function () {
    Route::get('/', [MaterialController::class, 'index'])->name('materials');
    Route::post('/create', [MaterialController::class, 'store'])->name('store.materials');
    Route::get('/edit/{id}', [MaterialController::class, 'edit'])->name('edit.materials');
    Route::post('/update/{id}', [MaterialController::class, 'update'])->name('update.materials');
    Route::delete('/delete/{id}', [MaterialController::class, 'delete'])->name('delete.materials');
});
