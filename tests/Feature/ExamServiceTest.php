<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ExamServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_auto_grading_calculates_objective_score_correctly()
    {
        // Mock data
        $question = \App\Models\Question::create([
            'question_bank_id' => 1,
            'type' => 'single_choice',
            'content' => 'Test Question',
            'score_default' => 10,
            'created_by' => 1
        ]);

        $optionTrue = \App\Models\QuestionOption::create([
            'question_id' => $question->id,
            'content' => 'True',
            'is_correct' => true,
        ]);
        $optionFalse = \App\Models\QuestionOption::create([
            'question_id' => $question->id,
            'content' => 'False',
            'is_correct' => false,
        ]);

        $exam = \App\Models\Exam::create([
            'title' => 'Test Exam',
            'class_subject_teacher_id' => 1,
            'status' => 'published',
            'type' => 'kuis',
            'duration_minutes' => 60,
            'passing_score' => 50,
            'max_attempts' => 1,
        ]);

        $session = \App\Models\ExamSession::create([
            'exam_id' => $exam->id,
            'student_id' => 1,
            'status' => 'submitted',
            'started_at' => now(),
            'finished_at' => now(),
        ]);

        // Correct Answer
        \App\Models\ExamAnswer::create([
            'exam_session_id' => $session->id,
            'question_id' => $question->id,
            'selected_option_ids' => [$optionTrue->id],
        ]);

        $service = new \App\Services\ExamService();
        $service->autoGradeSession($session);

        $session->refresh();
        $this->assertEquals(10, $session->total_score);
        $this->assertTrue($session->is_passed);
        $this->assertEquals(10, $session->answers->first()->score);
        $this->assertTrue($session->answers->first()->is_correct);
    }
}
