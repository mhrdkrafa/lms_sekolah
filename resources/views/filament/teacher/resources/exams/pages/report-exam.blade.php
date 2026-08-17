<x-filament-panels::page>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <x-filament::section class="text-center">
            <h3 class="text-sm font-semibold text-gray-500">Total Peserta</h3>
            <p class="text-3xl font-bold text-primary-600">{{ $totalParticipants }}</p>
        </x-filament::section>
        
        <x-filament::section class="text-center">
            <h3 class="text-sm font-semibold text-gray-500">Rata-rata Nilai</h3>
            <p class="text-3xl font-bold text-info-600">{{ number_format($averageScore, 1) }}</p>
        </x-filament::section>

        <x-filament::section class="text-center">
            <h3 class="text-sm font-semibold text-gray-500">Nilai Tertinggi</h3>
            <p class="text-3xl font-bold text-success-600">{{ number_format($highestScore, 1) }}</p>
        </x-filament::section>

        <x-filament::section class="text-center">
            <h3 class="text-sm font-semibold text-gray-500">Nilai Terendah</h3>
            <p class="text-3xl font-bold text-danger-600">{{ number_format($lowestScore, 1) }}</p>
        </x-filament::section>
    </div>

    @if($totalParticipants > 0)
        <x-filament::section heading="Tingkat Kelulusan (KKM: {{ $record->passing_score ?? '-' }})">
            @php
                $passPercentage = $totalParticipants > 0 ? ($passedParticipants / $totalParticipants) * 100 : 0;
            @endphp
            <div class="space-y-2">
                <div class="flex justify-between items-center text-sm">
                    <span class="font-bold text-success-600">Lulus: {{ $passedParticipants }} ({{ number_format($passPercentage, 1) }}%)</span>
                    <span class="font-bold text-danger-600">Tidak Lulus: {{ $totalParticipants - $passedParticipants }}</span>
                </div>
                <div class="w-full bg-danger-200 dark:bg-danger-900 rounded-full h-4 overflow-hidden flex">
                    <div class="bg-success-500 h-4" style="width: {{ $passPercentage }}%"></div>
                </div>
            </div>
        </x-filament::section>
        
        <x-filament::section heading="Analisis Butir Soal (Obyektif)">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse border border-gray-200 dark:border-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-800">
                        <tr>
                            <th class="border border-gray-200 dark:border-gray-700 p-3">No</th>
                            <th class="border border-gray-200 dark:border-gray-700 p-3">Potongan Soal</th>
                            <th class="border border-gray-200 dark:border-gray-700 p-3 text-center">Benar</th>
                            <th class="border border-gray-200 dark:border-gray-700 p-3 text-center">Salah</th>
                            <th class="border border-gray-200 dark:border-gray-700 p-3 text-center">Tdk Jawab</th>
                            <th class="border border-gray-200 dark:border-gray-700 p-3 text-center">Tingkat Kesulitan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($itemAnalysis as $index => $item)
                            <tr>
                                <td class="border border-gray-200 dark:border-gray-700 p-3 text-center">{{ $index + 1 }}</td>
                                <td class="border border-gray-200 dark:border-gray-700 p-3">
                                    <div class="line-clamp-2 prose dark:prose-invert text-sm max-w-sm">
                                        {!! strip_tags($item['question']) !!}
                                    </div>
                                </td>
                                <td class="border border-gray-200 dark:border-gray-700 p-3 text-center text-success-600 font-bold">{{ $item['correct'] }}</td>
                                <td class="border border-gray-200 dark:border-gray-700 p-3 text-center text-danger-600">{{ $item['incorrect'] }}</td>
                                <td class="border border-gray-200 dark:border-gray-700 p-3 text-center text-gray-500">{{ $item['unanswered'] }}</td>
                                <td class="border border-gray-200 dark:border-gray-700 p-3 text-center">
                                    @if($item['difficulty'] > 75)
                                        <span class="px-2 py-1 bg-success-100 text-success-800 rounded text-xs font-bold dark:bg-success-900/30 dark:text-success-400">Mudah ({{ $item['difficulty'] }}%)</span>
                                    @elseif($item['difficulty'] > 30)
                                        <span class="px-2 py-1 bg-warning-100 text-warning-800 rounded text-xs font-bold dark:bg-warning-900/30 dark:text-warning-400">Sedang ({{ $item['difficulty'] }}%)</span>
                                    @else
                                        <span class="px-2 py-1 bg-danger-100 text-danger-800 rounded text-xs font-bold dark:bg-danger-900/30 dark:text-danger-400">Sulit ({{ $item['difficulty'] }}%)</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-4 text-center text-gray-500">Tidak ada soal obyektif atau belum ada data.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <p class="text-xs text-gray-500 mt-2">* Tingkat kesulitan dihitung berdasarkan persentase siswa yang menjawab benar.</p>
        </x-filament::section>
    @else
        <div class="p-8 text-center bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
            <x-heroicon-o-document-chart-bar class="w-16 h-16 mx-auto text-gray-400 mb-4"/>
            <h3 class="text-lg font-bold">Belum Ada Data Laporan</h3>
            <p class="text-gray-500 mt-2">Belum ada siswa yang menyelesaikan ujian ini.</p>
        </div>
    @endif
</x-filament-panels::page>
