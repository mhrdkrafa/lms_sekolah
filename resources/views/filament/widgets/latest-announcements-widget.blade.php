<x-filament-widgets::widget>
    <x-filament::section>
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-xl font-bold flex items-center gap-2 text-gray-900 dark:text-white">
                <x-heroicon-o-megaphone class="w-6 h-6 text-primary-500"/>
                Pengumuman Terbaru
            </h2>
        </div>

        <div class="space-y-4">
            @foreach($announcements as $announcement)
                <div class="p-4 bg-gray-50 dark:bg-gray-800 rounded-lg border border-gray-100 dark:border-gray-700">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="font-semibold text-lg text-gray-800 dark:text-gray-100">{{ $announcement->title }}</h3>
                        <span class="text-xs text-gray-500 dark:text-gray-400">
                            {{ $announcement->created_at->diffForHumans() }}
                        </span>
                    </div>
                    <div class="prose dark:prose-invert max-w-none text-sm text-gray-600 dark:text-gray-300">
                        {!! $announcement->content !!}
                    </div>
                </div>
            @endforeach
            
            @if($announcements->isEmpty())
                <div class="py-6 text-center text-gray-500 dark:text-gray-400 text-sm">
                    Tidak ada pengumuman saat ini.
                </div>
            @endif
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
