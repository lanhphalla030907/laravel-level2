<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

/**
 * @OA\Info(
 *     title="Student Management API",
 *     version="1.0.0",
 *     description="API Documentation for Student Management System"
 * )
 *
 * @OA\Server(
 *     url="http://localhost",
 *     description="Local Development Server"
 * )
 *
 * @OA\Tag(
 *     name="Students",
 *     description="Student Management Endpoints"
 * )
 */
abstract class Controller
{
    use AuthorizesRequests;
}
