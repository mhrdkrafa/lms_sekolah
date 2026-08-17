<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GradeWeightConfig extends Model
{
    use HasFactory;

    protected $fillable = [
        'subject_id',
        'semester_id',
        'grade_component_id',
        'weight_percentage',
    ];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }

    public function gradeComponent()
    {
        return $this->belongsTo(GradeComponent::class);
    }
}
