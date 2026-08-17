<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class GenerateMonthlyBillsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-bills {--month= : Bulan dalam format Y-m (opsional, default bulan depan)}';

    protected $description = 'Generate tagihan SPP bulanan otomatis untuk semua siswa aktif';

    public function handle()
    {
        $month = $this->option('month');
        if (!$month) {
            // Jika tidak diisi, default ke bulan depan (misal: generate di tgl 25 untuk tagihan bulan depan)
            $month = now()->addMonth()->format('Y-m');
        }

        $this->info("Memulai generate tagihan untuk periode: {$month}");

        // Ambil tahun ajaran aktif
        $activeYear = \App\Models\AcademicYear::where('is_active', true)->first();
        if (!$activeYear) {
            $this->error("Tahun ajaran aktif tidak ditemukan!");
            return;
        }

        // Ambil semua tipe tagihan yang recurring (misal SPP)
        $billingTypes = \App\Models\BillingType::where('is_recurring', true)->get();
        if ($billingTypes->isEmpty()) {
            $this->warn("Tidak ada tipe tagihan bulanan (recurring) yang disetup.");
            return;
        }

        // Ambil semua siswa aktif
        $students = \App\Models\Student::where('status', 'active')->get();
        if ($students->isEmpty()) {
            $this->warn("Tidak ada siswa aktif.");
            return;
        }

        $count = 0;
        foreach ($students as $student) {
            foreach ($billingTypes as $billingType) {
                // Cek apakah tagihan untuk periode dan siswa ini sudah ada
                $exists = \App\Models\Bill::where('student_id', $student->id)
                    ->where('billing_type_id', $billingType->id)
                    ->where('period', $month)
                    ->exists();

                if (!$exists) {
                    // Tentukan due date (Jatuh Tempo)
                    $dueDateDay = $billingType->due_date_day ?? 10; // Default tanggal 10
                    $yearMonth = explode('-', $month); // [2026, 08]
                    $year = $yearMonth[0];
                    $monthNum = $yearMonth[1];

                    // Buat tanggal jatuh tempo. Jika bulan tersebut tidak punya tanggal $dueDateDay (misal 31 Feb), kita gunakan akhir bulan.
                    try {
                        $dueDate = \Carbon\Carbon::create($year, $monthNum, $dueDateDay)->format('Y-m-d');
                    } catch (\Exception $e) {
                        $dueDate = \Carbon\Carbon::create($year, $monthNum)->endOfMonth()->format('Y-m-d');
                    }

                    \App\Models\Bill::create([
                        'student_id' => $student->id,
                        'billing_type_id' => $billingType->id,
                        'academic_year_id' => $activeYear->id,
                        'period' => $month,
                        'amount' => $billingType->amount,
                        'due_date' => $dueDate,
                        'status' => 'unpaid',
                    ]);
                    $count++;
                }
            }
        }

        $this->info("Berhasil generate {$count} tagihan baru untuk periode {$month}.");
    }
}
