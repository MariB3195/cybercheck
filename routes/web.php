<?php

use App\Http\Controllers\WebsiteSecurityController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/website-security', [WebsiteSecurityController::class, 'index'])
    ->name('website-security.index');

Route::post('/website-security/scan', [WebsiteSecurityController::class, 'scan'])
    ->middleware('throttle:5,1')
    ->name('website-security.scan');

Route::get('/security-report', function () {
    return view('tools.security-report');
})->name('security-report.index');
