<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PatientController;

// This is the doorway Angular will use
Route::post('/patients', [PatientController::class, 'store']);