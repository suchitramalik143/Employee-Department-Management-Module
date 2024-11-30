<?php

use App\Http\Controllers\Admin\BulkActionController;
use App\Http\Controllers\Admin\CurrencyController;
use App\Http\Controllers\Admin\MaterialController;
use App\Http\Controllers\Admin\NodeController;
use App\Http\Controllers\Admin\SizeChartController;
use App\Http\Controllers\Admin\SupportEscalationController;
use App\Http\Controllers\Admin\SupportRequestController;
use App\Http\Controllers\Admin\TaskManagementController;
use App\Http\Controllers\SupportEscalationRoleController;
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
    Route::get('/order-template', [SupportController::class, 'orderTemplate'])->name('order.template');
    Route::get('/privacy-policy', [SupportController::class, 'privacyPolicy'])->name('support.privacy.policy');
    Route::get('/shipping-policy', [SupportController::class, 'shippingPolicy'])->name('support.shipping.policy');
    Route::get('/appointment', [SupportController::class, 'appointment'])->name('support.appointment');
    Route::post('/book-appointment', [SupportController::class, 'bookAppointment'])->name('support.book.appointment');


});
// size chart

// Route::group(['prefix' => 'size-charts'], function () {
//     Route::get('/', [SizeChartController::class, 'index'])->name('size.chart');
//     Route::post('/create', [SizeChartController::class, 'store'])->name('store.size.chart');
//     Route::get('/edit/{id}', [SizeChartController::class, 'edit'])->name('edit.size.chart');
//     Route::post('/update/{id}', [SizeChartController::class, 'update'])->name('update.size.chart');
//     Route::post('/delete/{id}', [SizeChartController::class, 'delete'])->name('delete.size.chart');

// });


// size chart
Route::resource('size-charts', SizeChartController::class, [
    'parameters' => ['size-charts' => 'id'],
]);

// currency
Route::resource('currency', CurrencyController::class, [
    'parameters' => ['currency' => 'id'],
]);

//materials
Route::resource('material', MaterialController::class, [
    'parameters' => ['material' => 'id'],
    'as' => 'admin',
]);
Route::get('/download', [MaterialController::class, 'download'])->name('download.excel.file');
Route::post('/update/bulk-data', [MaterialController::class, 'updateBulkData'])->name('bulk.data.update');

Route::get('/test-mail', [SupportController::class, 'mail']);


Route::group(['prefix' => 'bulk-action'], function () {
Route::get('/', [BulkActionController::class, 'bulkAction'])->name('bulk.action');
Route::get('/download', [BulkActionController::class, 'download'])->name('download.bulk.action.excel.file');
Route::post('/update/bulk-product-data', [BulkActionController::class, 'updateBulkProductData'])->name('bulk.product.data.update');

});
Route::resource('task', TaskManagementController::class, [
    'parameters' => ['task' => 'id'],
    'as' => 'admin',
]);
Route::resource('support-rule', SupportEscalationController::class, [
    'parameters' => ['support-rule' => 'id'],
    'as' => 'admin',
]);
