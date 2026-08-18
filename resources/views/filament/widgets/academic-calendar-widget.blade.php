<x-filament-widgets::widget>
    <x-filament::section>
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-xl font-bold flex items-center gap-2 text-gray-900 dark:text-white">
                <x-heroicon-o-calendar class="w-6 h-6 text-warning-500"/>
                Agenda Akademik Mendatang
            </h2>
        </div>

        <div class="space-y-4">
            @foreach($events as $event)
                <div class="flex items-center gap-4 p-3 hover:bg-gray-50 dark:hover:bg-gray-800 rounded-lg transition-colors border-b border-gray-100 dark:border-gray-800 last:border-0">
                    <div class="flex-shrink-0 flex flex-col items-center justify-center w-14 h-14 bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400 rounded-lg font-bold">
                        <span class="text-xs font-normal uppercase">{{ \Carbon\Carbon::parse($event->start_date)->translatedFormat('M') }}</span>
                        <span class="text-xl leading-none">{{ \Carbon\Carbon::parse($event->start_date)->format('d') }}</span>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800 dark:text-gray-200">{{ $event->title }}</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            {{ \Carbon\Carbon::parse($event->start_date)->translatedFormat('d M Y') }}
                            @if($event->start_date !== $event->end_date)
                                - {{ \Carbon\Carbon::parse($event->end_date)->translatedFormat('d M Y') }}
                            @endif
                        </p>
                        @if($event->description)
                            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1 line-clamp-1">{{ $event->description }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
            
            @if($events->isEmpty())
                <div class="py-6 text-center text-gray-500 dark:text-gray-400 text-sm">
                    Tidak ada agenda akademik dalam waktu dekat.
                </div>
            @endif
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
