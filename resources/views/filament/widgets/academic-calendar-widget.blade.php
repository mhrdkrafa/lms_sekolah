<x-filament-widgets::widget>
    <x-filament::section class="overflow-hidden shadow-sm">
        <div class="mb-5 flex items-center justify-between border-b border-gray-100 dark:border-gray-800 pb-3">
            <h2 class="text-lg font-bold flex items-center gap-2 text-gray-800 dark:text-gray-100">
                <div class="p-1.5 bg-warning-50 dark:bg-warning-500/10 rounded-lg">
                    <x-filament::icon icon="heroicon-o-calendar" class="w-4 h-4 text-warning-600 dark:text-warning-400" />
                </div>
                Agenda Akademik Mendatang
            </h2>
        </div>

        <div class="space-y-3">
            @foreach($events as $event)
                <div class="flex items-center gap-4 p-3 bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 hover:border-warning-300 dark:hover:border-warning-700 hover:shadow-sm rounded-xl transition-all group">
                    <div class="flex-shrink-0 flex flex-col items-center justify-center w-12 h-12 bg-gradient-to-br from-warning-50 to-warning-100 dark:from-warning-500/20 dark:to-warning-500/10 text-warning-700 dark:text-warning-400 rounded-lg border border-warning-200 dark:border-warning-500/20 shadow-inner">
                        <span class="text-[10px] font-semibold uppercase tracking-wider">{{ \Carbon\Carbon::parse($event->start_date)->translatedFormat('M') }}</span>
                        <span class="text-lg font-bold leading-none">{{ \Carbon\Carbon::parse($event->start_date)->format('d') }}</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="font-semibold text-sm text-gray-800 dark:text-gray-200 truncate group-hover:text-warning-600 dark:group-hover:text-warning-400 transition-colors">{{ $event->title }}</h3>
                        <p class="text-[11px] font-medium text-gray-500 dark:text-gray-400 mt-0.5">
                            {{ \Carbon\Carbon::parse($event->start_date)->translatedFormat('d M Y') }}
                            @if($event->start_date !== $event->end_date)
                                <span class="mx-1">&rarr;</span> {{ \Carbon\Carbon::parse($event->end_date)->translatedFormat('d M Y') }}
                            @endif
                        </p>
                    </div>
                </div>
            @endforeach
            
            @if($events->isEmpty())
                <div class="flex flex-col items-center justify-center py-8 text-center">
                    <div class="p-3 bg-gray-50 dark:bg-gray-800 rounded-full mb-3">
                        <x-filament::icon icon="heroicon-o-calendar-days" class="w-6 h-6 text-gray-400 dark:text-gray-500" />
                    </div>
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Tidak ada agenda akademik dalam waktu dekat</span>
                </div>
            @endif
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
