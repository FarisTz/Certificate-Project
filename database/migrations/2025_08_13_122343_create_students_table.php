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
        Schema::create('students', function (Blueprint $table) {
            $table->id();

            $table->string('student_name');
            $table->string('registration_number');
            $table->foreignId('college_id')->constrained('colleges')->onDelete('cascade');
            $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
            $table->string('level');
            $table->foreignId('department_id')->constrained('departments')->onDelete('cascade');
            $table->string('gender');
            $table->string('email');
            $table->string('mobile');
            $table->string('address');
            $table->date('start_date');
            $table->date('end_date');$table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
