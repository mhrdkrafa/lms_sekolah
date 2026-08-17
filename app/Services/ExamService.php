<?php

namespace App\Services;

use App\Models\Exam;
use App\Models\ExamAnswer;
use App\Models\ExamSession;
use Illuminate\Support\Str;

class ExamService
{
    /**
     * Start an exam session for a student and generate the question packet.
     */
    public function startSession(Exam $exam, int $studentId): ExamSession
    {
        // Cek apakah siswa sudah punya sesi yang belum selesai
        $existingSession = ExamSession::where('exam_id', $exam->id)
            ->where('student_id', $studentId)
            ->whereIn('status', ['not_started', 'in_progress'])
            ->first();

        if ($existingSession) {
            if ($existingSession->status === 'not_started') {
                $existingSession->update([
                    'status' => 'in_progress',
                    'started_at' => now(),
                ]);
            }
            return $existingSession;
        }

        // Cek max attempts
        $attemptsCount = ExamSession::where('exam_id', $exam->id)
            ->where('student_id', $studentId)
            ->count();

        if ($attemptsCount >= $exam->max_attempts) {
            throw new \Exception("Batas maksimal pengerjaan ujian ini sudah tercapai.");
        }

        // Buat sesi baru
        $session = ExamSession::create([
            'exam_id' => $exam->id,
            'student_id' => $studentId,
            'token' => Str::random(32),
            'attempt_number' => $attemptsCount + 1,
            'started_at' => now(),
            'status' => 'in_progress',
        ]);

        // Generate pertanyaan untuk siswa ini
        $examQuestions = $exam->examQuestions()->with('question.options')->get();

        if ($exam->randomize_questions) {
            $examQuestions = $examQuestions->shuffle();
        }

        foreach ($examQuestions as $eq) {
            // Kita cukup menyalin id soal ke ExamAnswer
            // Pengacakan opsi akan di-handle saat render (seeded) agar tetap ringan
            ExamAnswer::create([
                'exam_session_id' => $session->id,
                'question_id' => $eq->question_id,
                'score' => 0,
            ]);
        }

        return $session;
    }

    /**
     * Grade an objective exam session automatically.
     */
    public function autoGradeSession(ExamSession $session): void
    {
        $answers = $session->answers()->with('question.options')->get();
        $totalScore = 0;

        foreach ($answers as $answer) {
            $question = $answer->question;
            
            if (in_array($question->type, ['single_choice', 'true_false'])) {
                // Cari opsi yang benar
                $correctOption = $question->options->where('is_correct', true)->first();
                $selectedOptionIds = $answer->selected_option_ids ?? [];
                
                $isCorrect = false;
                if ($correctOption && count($selectedOptionIds) > 0) {
                    if ($selectedOptionIds[0] == $correctOption->id) {
                        $isCorrect = true;
                    }
                }

                // Ambil skor
                $examQuestion = $session->exam->examQuestions()->where('question_id', $question->id)->first();
                $scoreWeight = $examQuestion->score ?? $question->score_default;

                $finalScore = $isCorrect ? $scoreWeight : 0;

                $answer->update([
                    'is_correct' => $isCorrect,
                    'score' => $finalScore,
                ]);

                $totalScore += $finalScore;
            } elseif ($question->type === 'multi_choice') {
                $correctOptionIds = $question->options->where('is_correct', true)->pluck('id')->toArray();
                $selectedOptionIds = $answer->selected_option_ids ?? [];

                sort($correctOptionIds);
                sort($selectedOptionIds);

                $isCorrect = ($correctOptionIds === $selectedOptionIds);
                
                $examQuestion = $session->exam->examQuestions()->where('question_id', $question->id)->first();
                $scoreWeight = $examQuestion->score ?? $question->score_default;

                $finalScore = $isCorrect ? $scoreWeight : 0;

                $answer->update([
                    'is_correct' => $isCorrect,
                    'score' => $finalScore,
                ]);

                $totalScore += $finalScore;
            }
        }

        $isPassed = null;
        if ($session->exam->passing_score !== null) {
            $isPassed = $totalScore >= $session->exam->passing_score;
        }

        $session->update([
            'total_score' => $totalScore,
            'is_passed' => $isPassed,
        ]);
    }
}
