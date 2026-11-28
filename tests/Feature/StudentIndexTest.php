<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class StudentIndexTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    //docker compose exec laravel.test php artisan test --filter=StudentIndexTest 
    use RefreshDatabase;
    public function test_students_index_returns_successful_response(): void
    {
        $response = $this->getJson('/api/students');

        $response->assertStatus(200);

        $response->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'students',
                'pagination' => [
                    'current_page',
                    'last_page',
                    'per_page',
                    'total',
                ],
            ],
        ]);
    }
}
