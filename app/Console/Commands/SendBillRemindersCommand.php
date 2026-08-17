<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SendBillRemindersCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-bill-reminders';

    protected $description = 'Kirim notifikasi reminder tagihan yang mendekati jatuh tempo atau sudah lewat';

    public function handle()
    {
        $this->info('Mulai mengirim reminder tagihan...');

        // Cari tagihan H-3 jatuh tempo
        $hMinus3 = now()->addDays(3)->format('Y-m-d');
        $nearDueBills = \App\Models\Bill::whereIn('status', ['unpaid', 'partial'])
            ->whereDate('due_date', $hMinus3)
            ->with(['student.user', 'billingType'])
            ->get();

        foreach ($nearDueBills as $bill) {
            $user = $bill->student->user;
            if ($user) {
                \Filament\Notifications\Notification::make()
                    ->title('Tagihan Mendekati Jatuh Tempo')
                    ->body("Tagihan {$bill->billingType->name} periode {$bill->period} Anda akan jatuh tempo pada " . \Carbon\Carbon::parse($bill->due_date)->format('d M Y') . ". Harap segera melakukan pembayaran sebesar Rp " . number_format($bill->amount, 0, ',', '.'))
                    ->warning()
                    ->sendToDatabase($user);
            }
        }

        // Cari tagihan Overdue yang baru lewat 1 hari
        $hPlus1 = now()->subDays(1)->format('Y-m-d');
        $overdueBills = \App\Models\Bill::whereIn('status', ['overdue'])
            ->whereDate('due_date', $hPlus1)
            ->with(['student.user', 'billingType'])
            ->get();
            
        foreach ($overdueBills as $bill) {
            $user = $bill->student->user;
            if ($user) {
                \Filament\Notifications\Notification::make()
                    ->title('Tagihan Terlambat (Denda Berlaku)')
                    ->body("Tagihan {$bill->billingType->name} periode {$bill->period} Anda telah melewati jatuh tempo. Denda mungkin telah ditambahkan.")
                    ->danger()
                    ->sendToDatabase($user);
            }
        }

        $this->info('Selesai mengirim reminder: ' . $nearDueBills->count() . ' H-3, ' . $overdueBills->count() . ' Overdue (H+1).');
    }
}
