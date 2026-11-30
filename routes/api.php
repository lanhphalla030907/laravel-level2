<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClassGroupController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseOfferingController;
use App\Http\Controllers\EnrollmentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use Illuminate\Http\Request;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/students', [StudentController::class, 'store']);
    Route::get('/students/{id}', [StudentController::class, 'show']);
    Route::put('/students/{id}', [StudentController::class, 'update']);
    Route::get('/me', function (Request $request) {
        return $request->user();
    });

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::delete('/students/{id}', [StudentController::class, 'destroy']);
    //class-group
    Route::apiResource('class-groups', ClassGroupController::class)
        ->only(['index', 'store', 'show', 'update', 'destroy'])
        ->parameters(['class-groups' => 'id']);

    //enrollment
    // enrollments
    Route::apiResource('enrollments', EnrollmentController::class)
        ->only(['index', 'store', 'show', 'update', 'destroy'])
        ->parameters(['enrollments' => 'id']);
    //course offering
    Route::get('/course-offerings', [CourseOfferingController::class, 'index']);
    Route::post('/course-offerings', [CourseOfferingController::class, 'store']);
    Route::get('/course-offerings/{id}', [CourseOfferingController::class, 'show']);
    Route::put('/course-offerings/{id}', [CourseOfferingController::class, 'update']);
    Route::delete('/course-offerings/{id}', [CourseOfferingController::class, 'destroy']);
    //course
    Route::post('/course', [CourseController::class, 'store']);
    Route::get('/course/{id}', [CourseController::class, 'show']);
    Route::put('/course/{id}', [CourseController::class, 'update']);
    Route::delete('/course/{id}', [CourseController::class, 'destroy']);
});
Route::get('/course', [CourseController::class, 'index']);

Route::get('/students', [StudentController::class, 'index'])->middleware('throttle:60,1');
Route::prefix('v1')->group(function () {
    Route::get('/students', [StudentController::class, 'index'])
        ->middleware('throttle:60,1');
});
Route::get('/admin/dashboard', function () {
    return response()->json([
        'message' => 'Welcome admin',
    ]);
})->middleware(['auth:sanctum', 'can:view-admin-dashboard']);
