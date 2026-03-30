<?php

use App\Http\Controllers\Api\AuthApiController;
use Illuminate\Support\Facades\Route;

Route::post('/login-and-get-table', [AuthApiController::class, 'loginAndGetSchedule']);