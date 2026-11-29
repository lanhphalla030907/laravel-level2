<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use OpenApi\Attributes as OA;

#[OA\Info(
    title: 'Student Management API',
    version: '1.0.0',
    description: 'API Documentation for Student Management System'
)]
#[OA\Server(
    url: 'http://localhost',
    description: 'Local Development Server'
)]
#[OA\Tag(
    name: 'Students',
    description: 'Student Management Endpoints'
)]
#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'Sanctum Token'
)]
abstract class Controller
{
    use AuthorizesRequests;
}