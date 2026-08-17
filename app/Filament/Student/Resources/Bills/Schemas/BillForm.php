<?php

namespace App\Filament\Student\Resources\Bills\Schemas;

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
                TextInput::make('student_id')
                    ->required()
                    ->numeric(),
                TextInput::make('billing_type_id')
                    ->required()
                    ->numeric(),
                TextInput::make('academic_year_id')
                    ->numeric(),
                TextInput::make('period'),
                TextInput::make('amount')
                    ->required()
                    ->numeric(),
                TextInput::make('late_fee')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                DatePicker::make('due_date')
                    ->required(),
                Select::make('status')
                    ->options([
            'unpaid' => 'Unpaid',
            'partial' => 'Partial',
            'paid' => 'Paid',
            'overdue' => 'Overdue',
            'cancelled' => 'Cancelled',
        ])
                    ->default('unpaid')
                    ->required(),
            ]);
    }
}
