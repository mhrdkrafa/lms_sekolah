<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    protected $fillable = [
        'class_subject_teacher_id', 'title', 'type', 'duration_minutes', 
        'start_time', 'end_time', 'max_attempts', 'randomize_questions', 
        'randomize_options', 'passing_score', 'status'
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'randomize_questions' => 'boolean',
        'randomize_options' => 'boolean',
    ];

    public function classSubjectTeacher()
    {
        return $this->belongsTo(ClassSubjectTeacher::class);
    }

    public function examQuestions()
    {
        return $this->hasMany(ExamQuestion::class);
    }

    public function sessions()
    {
        return $this->hasMany(ExamSession::class);
    }
}
