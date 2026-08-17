<?php

namespace App\Services;

use App\Models\ClassSubjectTeacher;
use App\Models\FinalGrade;
use App\Models\GradeWeightConfig;
use App\Models\ReportCard;
use App\Models\Student;
use App\Models\StudentGrade;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class GradingService
{
    /**
     * Kalkulasi final_grades berbasis bobot aktif.
     */
    public function calculateFinalGrade(int $studentId, int $classSubjectTeacherId): ?FinalGrade
    {
        $cst = ClassSubjectTeacher::with(['subject'])->find($classSubjectTeacherId);
        if (!$cst) return null;

        // Get weights configured by this teacher for this subject & semester
        $weights = GradeWeightConfig::where('subject_id', $cst->subject_id)
            ->where('semester_id', $cst->semester_id)
            ->get();

        if ($weights->isEmpty()) {
            return null; // Cannot calculate if weights are not set
        }

        // Get student grades for this class subject
        $grades = StudentGrade::where('student_id', $studentId)
            ->where('class_subject_teacher_id', $classSubjectTeacherId)
            ->get()
            ->groupBy('grade_component_id');

        $finalScore = 0;

        foreach ($weights as $weight) {
            $componentId = $weight->grade_component_id;
            
            // Average of grades for this component
            $componentGrades = $grades->get($componentId);
            $averageScore = $componentGrades ? $componentGrades->avg('score') : 0;
            
            // Apply weight
            $finalScore += ($averageScore * ($weight->weight_percentage / 100));
        }

        $kkm = $cst->subject->kkm ?? 75;
        $isAboveKkm = $finalScore >= $kkm;

        // Predicate mapping (Example)
        $predicate = 'D';
        if ($finalScore >= 90) $predicate = 'A';
        elseif ($finalScore >= 80) $predicate = 'B';
        elseif ($finalScore >= 70) $predicate = 'C';

        $finalGrade = FinalGrade::updateOrCreate(
            [
                'student_id' => $studentId,
                'class_subject_teacher_id' => $classSubjectTeacherId,
            ],
            [
                'final_score' => $finalScore,
                'predicate' => $predicate,
                'is_above_kkm' => $isAboveKkm,
                'calculated_at' => now(),
            ]
        );

        return $finalGrade;
    }

    /**
     * Generate report_cards untuk satu kelas dan semester tertentu
     */
    public function generateClassReportCards(int $classroomId, int $semesterId, int $generatedByUserId): int
    {
        $students = Student::whereHas('classrooms', function ($q) use ($classroomId) {
            $q->where('classrooms.id', $classroomId);
        })->get();

        $count = 0;

        foreach ($students as $student) {
            // First, trigger calculation for all subjects of this student in this class
            $csts = ClassSubjectTeacher::where('classroom_id', $classroomId)
                ->where('semester_id', $semesterId)
                ->get();
            
            $totalFinalScore = 0;
            $subjectCount = 0;

            foreach ($csts as $cst) {
                $final = $this->calculateFinalGrade($student->id, $cst->id);
                if ($final) {
                    $totalFinalScore += $final->final_score;
                    $subjectCount++;
                }
            }

            // Calculate attendance summary
            $attendances = \App\Models\Attendance::where('student_id', $student->id)
                ->where('classroom_id', $classroomId)
                ->get();
            
            $attendanceSummary = [
                'hadir' => $attendances->where('status', 'hadir')->count(),
                'sakit' => $attendances->where('status', 'sakit')->count(),
                'izin' => $attendances->where('status', 'izin')->count(),
                'alpha' => $attendances->where('status', 'alpha')->count(),
                'terlambat' => $attendances->where('status', 'terlambat')->count(),
            ];

            ReportCard::updateOrCreate(
                [
                    'student_id' => $student->id,
                    'semester_id' => $semesterId,
                    'classroom_id' => $classroomId,
                ],
                [
                    'attendance_summary' => $attendanceSummary,
                    'status' => 'draft',
                    'generated_at' => now(),
                    'finalized_by' => null,
                ]
            );
            $count++;
        }

        // Calculate Rank in Class
        $reportCards = ReportCard::where('classroom_id', $classroomId)
            ->where('semester_id', $semesterId)
            ->get();
            
        // Map average scores
        $averages = [];
        foreach ($reportCards as $rc) {
            $finals = FinalGrade::where('student_id', $rc->student_id)
                ->whereHas('classSubjectTeacher', function ($q) use ($classroomId, $semesterId) {
                    $q->where('classroom_id', $classroomId)
                        ->where('semester_id', $semesterId);
                })->get();
            $avg = $finals->avg('final_score') ?? 0;
            $averages[$rc->id] = $avg;
        }

        // Sort descending
        arsort($averages);

        $rank = 1;
        foreach ($averages as $rcId => $avg) {
            ReportCard::where('id', $rcId)->update(['rank_in_class' => $rank]);
            $rank++;
        }

        return $count;
    }
}
