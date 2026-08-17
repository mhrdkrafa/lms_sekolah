<?php

namespace App\Filament\Resources\BillingTypes\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BillingTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Tagihan')
                    ->placeholder('Misal: SPP Bulanan')
                    ->required()
                    ->maxLength(255),
                TextInput::make('amount')
                    ->label('Nominal Tagihan Default')
                    ->required()
                    ->numeric()
                    ->prefix('Rp'),
                Toggle::make('is_recurring')
                    ->label('Tagihan Berulang (Bulanan)')
                    ->helperText('Aktifkan jika tagihan ini rutin setiap bulan (misal: SPP).')
                    ->live(),
                TextInput::make('due_date_day')
                    ->label('Tanggal Jatuh Tempo')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(31)
                    ->helperText('Misal: 10 untuk jatuh tempo tanggal 10 setiap bulannya.')
                    ->visible(fn ($get) => $get('is_recurring')),
                Select::make('late_fee_type')
                    ->label('Tipe Denda (Opsional)')
                    ->options([
                        'flat' => 'Nominal Flat (Rp)',
                        'percentage' => 'Persentase (%)',
                    ])
                    ->live(),
                TextInput::make('late_fee_amount')
                    ->label('Besaran Denda')
                    ->numeric()
                    ->visible(fn ($get) => $get('late_fee_type') !== null),
            ]);
    }
}
