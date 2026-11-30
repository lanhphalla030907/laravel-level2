<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('course_offerings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('class_group_id')->constrained()->cascadeOnDelete();

            $table->string('academic_year'); // ឧ. 2026-2027
            $table->string('term')->nullable(); // ឧ. Semester 1
            $table->string('status')->default('active');

            $table->timestamps();

            $table->unique(
                ['course_id', 'class_group_id', 'academic_year', 'term'],
                'course_offerings_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_offerings');
    }
};
