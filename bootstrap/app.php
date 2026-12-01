
<?php

use App\Exceptions\BaseApiException;
use App\Exceptions\ClassCapacityExceededException;
use App\Exceptions\DuplicateEnrollmentException;
use App\Exceptions\EnrollmentCannotBeCancelledException;
use App\Exceptions\InactiveCourseOfferingException;
use App\Helpers\ApiResponse;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {

        // Render API exceptions as JSON
        $exceptions->shouldRenderJsonWhen(
            fn(Request $request) =>
            $request->is('api/*') || $request->expectsJson(),
        );

        // Base API Exception
        $exceptions->render(function (BaseApiException $e) {
            return ApiResponse::error(
                $e->getMessage(),
                null,
                $e->getStatusCode()
            );
        });

        // Validation Exception
        $exceptions->render(function (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
                'data' => null,
            ], 422);
        });

        // Duplicate Enrollment Exception
        $exceptions->render(function (
            DuplicateEnrollmentException $e,
            Request $request
        ) {
            if ($request->is('api/*')) {
                return ApiResponse::error(
                    $e->getMessage(),
                    null,
                    409
                );
            }
        });

        // Inactive Course Offering Exception
        $exceptions->render(function (
            InactiveCourseOfferingException $e,
            Request $request
        ) {
            if ($request->is('api/*')) {
                return ApiResponse::error(
                    $e->getMessage(),
                    null,
                    422
                );
            }
        });

        // Class Capacity Exceeded Exception
        $exceptions->render(function (
            ClassCapacityExceededException $e,
            Request $request
        ) {
            if ($request->is('api/*')) {
                return ApiResponse::error(
                    $e->getMessage(),
                    null,
                    422
                );
            }
        });

        // Enrollment Cannot Be Cancelled Exception
        $exceptions->render(function (
            EnrollmentCannotBeCancelledException $e,
            Request $request
        ) {
            if ($request->is('api/*')) {
                return ApiResponse::error(
                    $e->getMessage(),
                    null,
                    422
                );
            }
        });
    })->create();

// 1. withExceptions()
// វាជាកន្លែងដែលយើងកំណត់របៀបគ្រប់គ្រង Exceptions នៅក្នុង Laravel Application។
// 2. shouldRenderJsonWhen()
// វាប្រាប់ Laravel ថ តើ Request ប្រភេទណាខ្លះគួរតែបង្ហាញ Error ជា JSON។
// 3. fn (Request $request) => ...
// នេះហៅថា Arrow Function ដែលជា Function សរសេរខ្លី។
// វាទទួល Request ពី Client ហើយពិនិត្យលក្ខខណ្ឌ។
// 4. $request->is('api/*')
// មានន័យថា Request ដែល URL ចាប់ផ្តើមដោយ api/។
// ឧទាហរណ៍៖
// - /api/students
// - /api/login
// - /api/students/10
// 5. $request->expectsJson()
// ពិនិត្យថា Client រំពឹងថានឹងទទួល JSON Response ឬអត់។ ឧទាហរណ៍ Client អាចផ្ញើ Header Accept: application/json។
// សរុប៖ បើ Request ចូល API ឬ Client រំពឹង JSON នោះ Laravel នឹង Render Exception ជា JSON។