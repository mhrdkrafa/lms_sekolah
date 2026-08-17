<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class FinanceDashboard extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-presentation-chart-line';
    
    protected static \UnitEnum|string|null $navigationGroup = 'Keuangan';
    
    protected static ?string $navigationLabel = 'Dashboard Keuangan';
    
    protected static ?string $title = 'Dashboard Keuangan';

    protected string $view = 'filament.pages.finance-dashboard';

    protected function getHeaderWidgets(): array
    {
        return [
            \App\Filament\Widgets\FinanceStatsWidget::class,
        ];
    }
}
