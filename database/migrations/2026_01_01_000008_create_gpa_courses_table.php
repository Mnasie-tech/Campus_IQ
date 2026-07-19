<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gpa_courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gpa_record_id')->constrained()->cascadeOnDelete();
            $table->string('course_name');
            $table->unsignedTinyInteger('credit');
            $table->string('grade');
            $table->decimal('grade_point', 3, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gpa_courses');
    }
};
