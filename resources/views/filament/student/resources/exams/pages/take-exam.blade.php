<x-filament-panels::page>
    @if($examSession)
    @php
        $durationMs = $exam->duration_minutes * 60 * 1000;
        $startedAtMs = $examSession->started_at->timestamp * 1000;
        $expiresAtMs = $startedAtMs + $durationMs;
        $nowMs = now()->timestamp * 1000;
        $remainingMs = max(0, $expiresAtMs - $nowMs);
    @endphp

    <div x-data="{
            remaining: {{ $remainingMs }},
            interval: null,
            init() {
                this.interval = setInterval(() => {
                    this.remaining -= 1000;
                    if (this.remaining <= 0) {
                        clearInterval(this.interval);
                        this.remaining = 0;
                        $wire.submitExam(true);
                    }
                }, 1000);

                document.addEventListener('visibilitychange', () => {
                    if (document.hidden) {
                        $wire.recordTabSwitch();
                    }
                });
            },
            get formattedTime() {
                let totalSeconds = Math.floor(this.remaining / 1000);
                let h = Math.floor(totalSeconds / 3600);
                let m = Math.floor((totalSeconds % 3600) / 60);
                let s = totalSeconds % 60;
                return `${h.toString().padStart(2, '0')}:${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`;
            }
        }"
        class="space-y-6"
    >
        <div class="sticky top-0 z-10 bg-white dark:bg-gray-800 p-4 rounded-lg shadow-sm flex justify-between items-center border dark:border-gray-700">
            <div>
                <h2 class="text-xl font-bold">{{ $exam->title }}</h2>
                <p class="text-sm text-gray-500">Peringatan: Jika Anda berpindah tab, aktivitas akan dicatat.</p>
            </div>
            <div class="text-2xl font-mono font-bold" :class="remaining < 300000 ? 'text-danger-600' : 'text-primary-600'" x-text="formattedTime">
            </div>
        </div>

        <div class="space-y-8">
            @foreach($examSession->answers as $index => $answer)
                @php $question = $answer->question; @endphp
                <x-filament::section>
                    <div class="flex gap-4">
                        <div class="font-bold text-lg">{{ $index + 1 }}.</div>
                        <div class="flex-1 space-y-4">
                            <div class="prose dark:prose-invert max-w-none">
                                {!! $question->content !!}
                            </div>
                            
                            <div class="mt-4">
                                @if(in_array($question->type, ['single_choice', 'true_false']))
                                    <div class="space-y-2">
                                        @foreach($question->options as $option)
                                            <label class="flex items-center gap-3 p-3 rounded-lg border dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 cursor-pointer">
                                                <input type="radio" 
                                                       wire:model.defer="answers.{{ $question->id }}" 
                                                       name="q_{{ $question->id }}" 
                                                       value="{{ $option->id }}"
                                                       class="text-primary-600 border-gray-300 shadow-sm focus:border-primary-300 focus:ring focus:ring-primary-200 focus:ring-opacity-50">
                                                <span class="prose dark:prose-invert max-w-none">{!! $option->content !!}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                @elseif($question->type === 'multi_choice')
                                    <div class="space-y-2">
                                        @foreach($question->options as $option)
                                            <label class="flex items-center gap-3 p-3 rounded-lg border dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 cursor-pointer">
                                                <input type="checkbox" 
                                                       wire:model.defer="answers.{{ $question->id }}" 
                                                       value="{{ $option->id }}"
                                                       class="rounded text-primary-600 shadow-sm focus:border-primary-300 focus:ring focus:ring-primary-200 focus:ring-opacity-50">
                                                <span class="prose dark:prose-invert max-w-none">{!! $option->content !!}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                @else
                                    <textarea wire:model.defer="answers.{{ $question->id }}" 
                                              rows="4" 
                                              class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 shadow-sm focus:border-primary-500 focus:ring-primary-500"
                                              placeholder="Ketik jawaban Anda di sini..."></textarea>
                                @endif
                            </div>
                        </div>
                    </div>
                </x-filament::section>
            @endforeach
        </div>

        <div class="flex justify-end pt-4">
            <x-filament::button wire:click="submitExam" size="lg">
                Selesai & Kumpulkan Jawaban
            </x-filament::button>
        </div>
    </div>
    @endif
</x-filament-panels::page>
