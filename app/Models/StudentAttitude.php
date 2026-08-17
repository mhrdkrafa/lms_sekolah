<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StudentAttitude extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'semester_id',
        'spiritual_score',
        'social_score',
        'homeroom_note',
        'input_by',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }

    public function inputBy()
    {
        return $this->belongsTo(Teacher::class, 'input_by');
    }
}
