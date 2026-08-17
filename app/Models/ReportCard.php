<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ReportCard extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'semester_id',
        'classroom_id',
        'pdf_path',
        'attendance_summary',
        'rank_in_class',
        'status',
        'generated_at',
        'finalized_by',
    ];

    protected $casts = [
        'attendance_summary' => 'array',
        'generated_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function finalizedBy()
    {
        return $this->belongsTo(User::class, 'finalized_by');
    }
}
