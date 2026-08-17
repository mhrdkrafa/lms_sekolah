<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FinanceStatsWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $totalPendapatan = \App\Models\Payment::where('status', 'verified')->sum('amount_paid');
        
        $totalTunggakan = \App\Models\Bill::whereIn('status', ['unpaid', 'partial', 'overdue'])
            ->selectRaw('SUM(amount + late_fee) as total')
            ->value('total') ?? 0;

        $pembayaranBulanIni = \App\Models\Payment::where('status', 'verified')
            ->whereMonth('paid_at', now()->month)
            ->whereYear('paid_at', now()->year)
            ->sum('amount_paid');

        return [
            Stat::make('Total Pendapatan Terverifikasi', 'Rp ' . number_format($totalPendapatan, 0, ',', '.'))
                ->icon('heroicon-o-banknotes')
                ->color('success'),
            Stat::make('Total Tunggakan (Belum Dibayar)', 'Rp ' . number_format($totalTunggakan, 0, ',', '.'))
                ->icon('heroicon-o-exclamation-triangle')
                ->color('danger'),
            Stat::make('Pendapatan Bulan Ini', 'Rp ' . number_format($pembayaranBulanIni, 0, ',', '.'))
                ->icon('heroicon-o-chart-bar')
                ->color('primary'),
        ];
    }
}
