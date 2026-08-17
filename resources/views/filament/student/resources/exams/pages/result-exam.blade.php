<x-filament-panels::page>
    <div class="space-y-6">
        <x-filament::section>
            <div class="text-center space-y-4 py-8">
                <h2 class="text-2xl font-bold text-gray-700 dark:text-gray-300">Skor Akhir Anda</h2>
                <div class="text-6xl font-black text-primary-600">
                    {{ number_format($examSession->total_score, 1) }}
                </div>
                @if($exam->passing_score !== null)
                    <div class="mt-4">
                        @if($examSession->is_passed)
                            <span class="px-4 py-2 rounded-full bg-success-100 text-success-800 font-bold dark:bg-success-900/30 dark:text-success-400">LULUS</span>
                        @else
                            <span class="px-4 py-2 rounded-full bg-danger-100 text-danger-800 font-bold dark:bg-danger-900/30 dark:text-danger-400">TIDAK LULUS (KKM: {{ $exam->passing_score }})</span>
                        @endif
                    </div>
                @endif
                <p class="text-gray-500 mt-2">Waktu Selesai: {{ $examSession->finished_at?->format('d M Y, H:i') }}</p>
            </div>
        </x-filament::section>

        <h3 class="text-xl font-bold">Detail Jawaban</h3>
        <div class="space-y-6">
            @foreach($examSession->answers as $index => $answer)
                @php $question = $answer->question; @endphp
                <x-filament::section>
                    <div class="flex gap-4">
                        <div class="font-bold text-lg">{{ $index + 1 }}.</div>
                        <div class="flex-1 space-y-4">
                            <div class="prose dark:prose-invert max-w-none">
                                {!! $question->content !!}
                            </div>
                            
                            <div class="mt-4 p-4 rounded-lg bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700">
                                <p class="text-sm font-semibold text-gray-500 mb-2">Jawaban Anda:</p>
                                
                                @if(in_array($question->type, ['single_choice', 'true_false', 'multi_choice']))
                                    <ul class="list-disc list-inside space-y-1">
                                        @php
                                            $selectedIds = is_array($answer->selected_option_ids) ? $answer->selected_option_ids : [];
                                            $selectedOptions = $question->options->whereIn('id', $selectedIds);
                                        @endphp
                                        
                                        @forelse($selectedOptions as $opt)
                                            <li>{!! strip_tags($opt->content) !!}</li>
                                        @empty
                                            <li class="text-gray-400 italic">Tidak dijawab</li>
                                        @endforelse
                                    </ul>
                                @else
                                    <p class="whitespace-pre-wrap">{{ $answer->answer_text ?: '(Tidak dijawab)' }}</p>
                                @endif

                                <div class="mt-4 flex items-center justify-between border-t border-gray-200 dark:border-gray-700 pt-3">
                                    <div class="flex items-center gap-2">
                                        @if(in_array($question->type, ['essay', 'short_answer']))
                                            @if($answer->graded_at)
                                                <span class="text-success-600 font-bold">Selesai Dinilai</span>
                                            @else
                                                <span class="text-warning-600 font-bold">Menunggu Penilaian Guru</span>
                                            @endif
                                        @else
                                            @if($answer->is_correct)
                                                <span class="text-success-600 font-bold flex items-center gap-1"><x-heroicon-o-check-circle class="w-5 h-5"/> Benar</span>
                                            @else
                                                <span class="text-danger-600 font-bold flex items-center gap-1"><x-heroicon-o-x-circle class="w-5 h-5"/> Salah</span>
                                            @endif
                                        @endif
                                    </div>
                                    <div class="font-bold">Skor: {{ $answer->score }}</div>
                                </div>

                                @if($question->explanation)
                                    <div class="mt-4 bg-primary-50 dark:bg-primary-900/20 p-3 rounded-lg text-primary-800 dark:text-primary-300">
                                        <p class="font-bold text-sm">Pembahasan:</p>
                                        <div class="mt-1 prose dark:prose-invert max-w-none text-sm">
                                            {!! nl2br(htmlspecialchars($question->explanation)) !!}
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </x-filament::section>
            @endforeach
        </div>
    </div>
</x-filament-panels::page>
