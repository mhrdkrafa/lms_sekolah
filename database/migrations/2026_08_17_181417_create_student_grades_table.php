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
        Schema::create('student_grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->restrictOnDelete();
            $table->foreignId('class_subject_teacher_id')->constrained('class_subject_teacher')->restrictOnDelete();
            $table->foreignId('grade_component_id')->constrained()->restrictOnDelete();
            $table->enum('source_type', ['manual', 'assignment', 'exam']);
            $table->bigInteger('source_id')->nullable();
            $table->decimal('score', 5, 2);
            $table->text('note')->nullable();
            $table->foreignId('input_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_grades');
    }
};
