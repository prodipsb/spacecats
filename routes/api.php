<?php

use App\Http\Controllers\UserReportController;
use Illuminate\Support\Facades\Route;

Route::get('/ping', function () {
    return ['status' => 'API test OK'];
});

Route::get('/v1/reports/user-logins', UserReportController::class);
