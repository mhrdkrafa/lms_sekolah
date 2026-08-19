<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Student extends Model
{
    protected $fillable = ['user_id', 'nis', 'nisn', 'gender', 'birth_place', 'birth_date', 'address', 'enrollment_date', 'status'];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function guardians(): BelongsToMany
    {
        return $this->belongsToMany(Guardian::class);
    }

    public function classrooms(): BelongsToMany
    {
        return $this->belongsToMany(Classroom::class)
            ->withPivot('status')
            ->withTimestamps();
    }

    public function submissions()
    {
        return $this->hasMany(AssignmentSubmission::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function studentGrades()
    {
        return $this->hasMany(StudentGrade::class);
    }

    public function finalGrades()
    {
        return $this->hasMany(FinalGrade::class);
    }

    public function attitudes()
    {
        return $this->hasMany(StudentAttitude::class);
    }

    public function reportCards()
    {
        return $this->hasMany(ReportCard::class);
    }

    public function bills()
    {
        return $this->hasMany(Bill::class);
    }
}
