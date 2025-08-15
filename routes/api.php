<?php

use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\HealthcareProfessionalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes
Route::post('/auth/register', [AuthController::class, 'register']); // register
Route::post('/auth/login', [AuthController::class, 'login']); // login

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Authentication
    Route::post('/auth/logout', [AuthController::class, 'logout']); // logout
    Route::get('/user', [AuthController::class, 'profile']); // get user profile

    // Healthcare Professionals
    Route::get('/healthcare-professionals', [HealthcareProfessionalController::class, 'index']); // get all healthcare professionals

    // Appointments
    Route::get('/appointments', [AppointmentController::class, 'index']); // get all appointments
    Route::post('/appointments', [AppointmentController::class, 'store']); // book appointment
    Route::get('/appointments/{id}', [AppointmentController::class, 'show']); // get appointment by id
    Route::delete('/appointments/{id}', [AppointmentController::class, 'destroy']); // cancel appointment
    Route::patch('/appointments/{id}/complete', [AppointmentController::class, 'complete']); // complete appointment
});
