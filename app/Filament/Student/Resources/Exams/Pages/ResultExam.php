<?php

namespace App\Filament\Student\Resources\Exams\Pages;

use App\Filament\Student\Resources\Exams\ExamResource;
use Filament\Resources\Pages\Page;
use App\Models\Exam;
use App\Models\ExamSession;

class ResultExam extends Page
{
    protected static string $resource = ExamResource::class;

    protected string $view = 'filament.student.resources.exams.pages.result-exam';

    public ?Exam $exam = null;
    public ?ExamSession $examSession = null;

    public function mount($exam)
    {
        $this->exam = Exam::findOrFail($exam);
        $studentId = auth()->user()->student->id;

        $this->examSession = ExamSession::where('exam_id', $this->exam->id)
            ->where('student_id', $studentId)
            ->latest()
            ->first();

        if (!$this->examSession || in_array($this->examSession->status, ['not_started', 'in_progress'])) {
            \Filament\Notifications\Notification::make()
                ->title('Belum Ada Hasil')
                ->body('Anda belum menyelesaikan ujian ini.')
                ->warning()
                ->send();
            return redirect()->route('filament.student.resources.exams.index');
        }

        $this->examSession->load('answers.question.options');
    }

    public function getHeading(): string
    {
        return 'Hasil Ujian: ' . $this->exam->title;
    }
}
