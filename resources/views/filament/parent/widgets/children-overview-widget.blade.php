<x-filament-widgets::widget>
    <x-filament::section>
        <div class="mb-4">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white">Ringkasan Anak Anda</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($children as $child)
                <div class="p-4 bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">{{ $child->user->name }}</h3>
                        <span class="px-2 py-1 text-xs font-medium bg-primary-100 text-primary-700 dark:bg-primary-500/10 dark:text-primary-400 rounded-full">
                            NIS: {{ $child->nis }}
                        </span>
                    </div>

                    <div class="space-y-3">
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-500 dark:text-gray-400">Kelas Aktif</span>
                            <span class="font-medium text-gray-900 dark:text-gray-100">
                                @php
                                    $activeClass = $child->classroomStudents->where('status', 'active')->first();
                                @endphp
                                {{ $activeClass ? $activeClass->classroom->name : 'Belum ada kelas' }}
                            </span>
                        </div>

                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-500 dark:text-gray-400">Total Tagihan (Belum Lunas)</span>
                            <span class="font-medium text-danger-600 dark:text-danger-400">
                                @php
                                    $unpaidBills = $child->bills->whereIn('status', ['unpaid', 'overdue', 'partial'])->sum(function($bill) {
                                        return $bill->amount + $bill->late_fee;
                                    });
                                @endphp
                                Rp {{ number_format($unpaidBills, 0, ',', '.') }}
                            </span>
                        </div>
                        
                        <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700 flex gap-2">
                            <x-filament::button size="sm" outlined tag="a" href="/parent/students/{{ $child->id }}">
                                Lihat Detail
                            </x-filament::button>
                            <x-filament::button size="sm" color="success" outlined tag="a" href="/parent/bills">
                                Lihat Tagihan
                            </x-filament::button>
                        </div>
                    </div>
                </div>
            @endforeach
            
            @if($children->isEmpty())
                <div class="col-span-full py-8 text-center text-gray-500 dark:text-gray-400">
                    Belum ada data anak yang terhubung dengan akun Anda.
                </div>
            @endif
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
