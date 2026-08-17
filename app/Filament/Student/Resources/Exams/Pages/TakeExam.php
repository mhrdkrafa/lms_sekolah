<?php

namespace App\Filament\Student\Resources\Exams\Pages;

use App\Filament\Student\Resources\Exams\ExamResource;
use Filament\Resources\Pages\Page;
use App\Models\Exam;
use App\Models\ExamSession;
use App\Services\ExamService;

class TakeExam extends Page
{
    protected static string $resource = ExamResource::class;

    protected string $view = 'filament.student.resources.exams.pages.take-exam';

    public ?Exam $exam = null;
    public ?ExamSession $examSession = null;
    public array $answers = [];

    // Untuk menghindari konflik dengan nama property Livewire
    public function mount($exam)
    {
        $this->exam = Exam::findOrFail($exam);
        $studentId = auth()->user()->student->id;
        
        $examService = app(ExamService::class);
        
        try {
            $this->examSession = $examService->startSession($this->exam, $studentId);
        } catch (\Exception $e) {
            \Filament\Notifications\Notification::make()
                ->title('Tidak dapat memulai ujian')
                ->body($e->getMessage())
                ->danger()
                ->send();
            return redirect()->route('filament.student.resources.exams.index');
        }

        if (in_array($this->examSession->status, ['submitted', 'expired'])) {
            return redirect()->route('filament.student.resources.exams.result', ['exam' => $this->exam->id]);
        }

        $this->examSession->load('answers.question.options');
        foreach ($this->examSession->answers as $ans) {
            $type = $ans->question->type;
            if ($type === 'single_choice' || $type === 'true_false') {
                $this->answers[$ans->question_id] = $ans->selected_option_ids[0] ?? null;
            } elseif ($type === 'multi_choice') {
                $this->answers[$ans->question_id] = $ans->selected_option_ids ?? [];
            } else {
                $this->answers[$ans->question_id] = $ans->answer_text ?? '';
            }
        }
    }

    public function getHeading(): string
    {
        return $this->exam->title;
    }

    public function recordTabSwitch()
    {
        if ($this->examSession) {
            $this->examSession->increment('tab_switch_count');
            \Filament\Notifications\Notification::make()
                ->title('Peringatan!')
                ->body('Anda terdeteksi berpindah tab. Kejadian ini dicatat.')
                ->warning()
                ->send();
        }
    }

    public function submitExam($isExpired = false)
    {
        // Simpan jawaban
        foreach ($this->examSession->answers as $ans) {
            $type = $ans->question->type;
            $val = $this->answers[$ans->question_id] ?? null;
            
            if ($type === 'single_choice' || $type === 'true_false') {
                $ans->selected_option_ids = $val ? [(int)$val] : [];
            } elseif ($type === 'multi_choice') {
                $ans->selected_option_ids = is_array($val) ? array_map('intval', $val) : [];
            } else {
                $ans->answer_text = (string)$val;
            }
            
            $ans->save();
        }

        $this->examSession->update([
            'status' => $isExpired ? 'expired' : 'submitted',
            'finished_at' => now(),
        ]);

        app(ExamService::class)->autoGradeSession($this->examSession);

        \Filament\Notifications\Notification::make()
            ->title($isExpired ? 'Waktu habis!' : 'Berhasil disubmit')
            ->body('Ujian telah selesai.')
            ->success()
            ->send();

        return redirect()->route('filament.student.resources.exams.result', ['exam' => $this->exam->id]);
    }
}
