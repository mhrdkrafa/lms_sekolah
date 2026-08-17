<x-filament-panels::page>
    <form wire:submit.prevent="saveAttendances" class="space-y-6">
        <x-filament::section>
            {{ $this->form }}
        </x-filament::section>

        @if(!empty($students))
        <x-filament::section heading="Daftar Siswa">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse border border-gray-200 dark:border-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-800">
                        <tr>
                            <th class="border border-gray-200 dark:border-gray-700 p-3 w-16 text-center">No</th>
                            <th class="border border-gray-200 dark:border-gray-700 p-3">Nama Siswa</th>
                            <th class="border border-gray-200 dark:border-gray-700 p-3 w-48 text-center">Kehadiran</th>
                            <th class="border border-gray-200 dark:border-gray-700 p-3">Catatan Tambahan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $index => $student)
                        <tr>
                            <td class="border border-gray-200 dark:border-gray-700 p-3 text-center">{{ $index + 1 }}</td>
                            <td class="border border-gray-200 dark:border-gray-700 p-3">
                                <strong>{{ $student->user->name }}</strong>
                                <div class="text-xs text-gray-500">{{ $student->nis }}</div>
                            </td>
                            <td class="border border-gray-200 dark:border-gray-700 p-3 text-center">
                                <x-filament::input.wrapper>
                                    <x-filament::input.select wire:model="attendances.{{ $student->id }}.status">
                                        <option value="hadir">Hadir</option>
                                        <option value="sakit">Sakit</option>
                                        <option value="izin">Izin</option>
                                        <option value="alpha">Alpha</option>
                                        <option value="terlambat">Terlambat</option>
                                    </x-filament::input.select>
                                </x-filament::input.wrapper>
                            </td>
                            <td class="border border-gray-200 dark:border-gray-700 p-3">
                                <x-filament::input.wrapper>
                                    <x-filament::input type="text" wire:model="attendances.{{ $student->id }}.note" placeholder="Keterangan..." />
                                </x-filament::input.wrapper>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6 flex justify-end">
                <x-filament::button type="submit" size="lg">
                    Simpan Presensi
                </x-filament::button>
            </div>
        </x-filament::section>
        @endif
    </form>
</x-filament-panels::page>
