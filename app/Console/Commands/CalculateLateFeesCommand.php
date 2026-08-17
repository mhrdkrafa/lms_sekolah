<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CalculateLateFeesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:calculate-late-fees';

    protected $description = 'Menghitung dan menambahkan denda keterlambatan untuk tagihan yang jatuh tempo';

    public function handle()
    {
        $this->info("Mengecek tagihan yang terlambat...");

        // Ambil tagihan yang overdue atau belum lunas dan jatuh temponya sudah lewat
        $overdueBills = \App\Models\Bill::whereIn('status', ['unpaid', 'partial', 'overdue'])
            ->whereDate('due_date', '<', now()->format('Y-m-d'))
            ->with('billingType')
            ->get();

        if ($overdueBills->isEmpty()) {
            $this->info("Tidak ada tagihan yang terlambat.");
            return;
        }

        $count = 0;
        foreach ($overdueBills as $bill) {
            $billingType = $bill->billingType;
            
            // Cek apakah billing type punya denda
            if ($billingType && $billingType->late_fee_type && $billingType->late_fee_amount > 0) {
                
                // Hitung hari keterlambatan
                $daysLate = now()->diffInDays(\Carbon\Carbon::parse($bill->due_date));
                
                if ($daysLate > 0) {
                    $lateFee = 0;
                    if ($billingType->late_fee_type === 'flat') {
                        // Misal: denda flat adalah flat per HARI keterlambatan
                        $lateFee = $billingType->late_fee_amount * $daysLate;
                    } elseif ($billingType->late_fee_type === 'percentage') {
                        // Denda persentase dari tagihan awal
                        // Atau persentase per bulan? Kita asumsikan persentase 1 kali denda saat lewat jatuh tempo
                        $lateFee = ($billingType->late_fee_amount / 100) * $bill->amount;
                    }

                    // Update denda dan ubah status menjadi overdue
                    $bill->update([
                        'late_fee' => $lateFee,
                        'status' => 'overdue'
                    ]);
                    $count++;
                }
            } else {
                // Tidak ada denda, tapi statusnya perlu diset overdue
                if ($bill->status !== 'overdue') {
                    $bill->update(['status' => 'overdue']);
                }
            }
        }

        $this->info("Berhasil mengupdate status overdue dan menghitung denda untuk {$count} tagihan.");
    }
}
