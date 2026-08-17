<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FinalGrade extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'class_subject_teacher_id',
        'final_score',
        'predicate',
        'is_above_kkm',
        'teacher_note',
        'calculated_at',
    ];

    protected $casts = [
        'is_above_kkm' => 'boolean',
        'calculated_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function classSubjectTeacher()
    {
        return $this->belongsTo(ClassSubjectTeacher::class);
    }
}
