<?php

namespace App\Filament\Teacher\Resources\Exams\Pages;

use App\Filament\Teacher\Resources\Exams\ExamResource;
use Filament\Resources\Pages\Page;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use App\Models\ExamSession;
use App\Models\ExamAnswer;

class ReportExam extends Page
{
    use InteractsWithRecord;

    protected static string $resource = ExamResource::class;

    protected string $view = 'filament.teacher.resources.exams.pages.report-exam';

    public $totalParticipants = 0;
    public $passedParticipants = 0;
    public $averageScore = 0;
    public $highestScore = 0;
    public $lowestScore = 0;
    
    public $itemAnalysis = [];

    public function mount(int | string $record): void
    {
        $this->record = $this->resolveRecord($record);
        
        $sessions = ExamSession::where('exam_id', $this->record->id)
            ->whereIn('status', ['submitted', 'expired'])
            ->get();
            
        $this->totalParticipants = $sessions->count();
        
        if ($this->totalParticipants > 0) {
            $this->passedParticipants = $sessions->where('is_passed', true)->count();
            $this->averageScore = $sessions->avg('total_score');
            $this->highestScore = $sessions->max('total_score');
            $this->lowestScore = $sessions->min('total_score');
        }

        $questions = $this->record->examQuestions()->with('question')->get();
        foreach ($questions as $examQuestion) {
            $q = $examQuestion->question;
            if (in_array($q->type, ['single_choice', 'multi_choice', 'true_false'])) {
                $answers = ExamAnswer::where('question_id', $q->id)
                    ->whereHas('session', function($query) {
                        $query->where('exam_id', $this->record->id)
                              ->whereIn('status', ['submitted', 'expired']);
                    })
                    ->get();
                
                $correct = $answers->where('is_correct', true)->count();
                // for single_choice/true_false it's array with 1 item, if empty array [] it means unanswered
                $answeredCount = $answers->filter(function($ans) {
                    return !empty($ans->selected_option_ids);
                })->count();

                $incorrect = $answeredCount - $correct;
                $unanswered = $answers->count() - $answeredCount;

                $this->itemAnalysis[] = [
                    'question' => $q->content,
                    'type' => $q->type,
                    'correct' => $correct,
                    'incorrect' => $incorrect,
                    'unanswered' => $unanswered,
                    'total' => $answers->count(),
                    'difficulty' => $answers->count() > 0 ? round(($correct / $answers->count()) * 100, 1) : 0,
                ];
            }
        }
    }

    public function getHeading(): string
    {
        return 'Laporan Ujian: ' . $this->record->title;
    }
}
