<?php

namespace App\Filament\Resources\Bills\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BillForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('student_id')
                    ->label('Siswa')
                    ->relationship('student.user', 'name')
                    ->searchable()
                    ->required(),
                Select::make('billing_type_id')
                    ->label('Jenis Tagihan')
                    ->relationship('billingType', 'name')
                    ->required(),
                Select::make('academic_year_id')
                    ->label('Tahun Ajaran (Opsional)')
                    ->relationship('academicYear', 'name'),
                TextInput::make('period')
                    ->label('Periode')
                    ->placeholder('Contoh: 2026-08'),
                TextInput::make('amount')
                    ->label('Nominal Tagihan')
                    ->required()
                    ->numeric()
                    ->prefix('Rp'),
                TextInput::make('late_fee')
                    ->label('Denda Keterlambatan')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->prefix('Rp'),
                DatePicker::make('due_date')
                    ->label('Jatuh Tempo')
                    ->required(),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'unpaid' => 'Belum Dibayar',
                        'partial' => 'Dibayar Sebagian',
                        'paid' => 'Lunas',
                        'overdue' => 'Jatuh Tempo (Menunggak)',
                        'cancelled' => 'Dibatalkan',
                    ])
                    ->default('unpaid')
                    ->required(),
            ]);
    }
}
