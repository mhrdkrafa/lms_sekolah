<x-filament-widgets::widget>
    <x-filament::section class="overflow-hidden border-t-4 border-t-primary-500 shadow-sm">
        <div class="mb-5 flex items-center justify-between border-b border-gray-100 dark:border-gray-800 pb-3">
            <h2 class="text-lg font-bold flex items-center gap-2 text-gray-800 dark:text-gray-100">
                <div class="p-1.5 bg-primary-50 dark:bg-primary-500/10 rounded-lg">
                    <x-filament::icon icon="heroicon-o-megaphone" class="w-4 h-4 text-primary-600 dark:text-primary-400" />
                </div>
                Pengumuman Terbaru
            </h2>
        </div>

        <div class="space-y-4">
            @foreach($announcements as $announcement)
                <div class="relative pl-4 border-l-2 border-primary-400 dark:border-primary-600 transition-all hover:pl-5 hover:border-primary-500 group">
                    <div class="flex justify-between items-start mb-1">
                        <h3 class="font-semibold text-base text-gray-800 dark:text-gray-200 group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors">{{ $announcement->title }}</h3>
                        <span class="inline-flex items-center gap-1 text-[11px] font-medium text-gray-500 dark:text-gray-400 bg-gray-100 dark:bg-gray-800 px-2 py-0.5 rounded-full">
                            <x-filament::icon icon="heroicon-o-clock" class="w-3 h-3" />
                            {{ $announcement->created_at->diffForHumans() }}
                        </span>
                    </div>
                    <div class="prose prose-sm dark:prose-invert max-w-none text-gray-600 dark:text-gray-400 line-clamp-2">
                        {!! $announcement->content !!}
                    </div>
                </div>
            @endforeach
            
            @if($announcements->isEmpty())
                <div class="flex flex-col items-center justify-center py-8 text-center">
                    <div class="p-3 bg-gray-50 dark:bg-gray-800 rounded-full mb-3">
                        <x-filament::icon icon="heroicon-o-inbox" class="w-6 h-6 text-gray-400 dark:text-gray-500" />
                    </div>
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Tidak ada pengumuman saat ini</span>
                </div>
            @endif
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
