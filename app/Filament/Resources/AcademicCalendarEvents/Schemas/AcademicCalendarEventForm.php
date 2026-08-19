<?php

namespace App\Filament\Resources\AcademicCalendarEvents\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AcademicCalendarEventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('semester_id')
                    ->relationship('semester', 'name')
                    ->getOptionLabelFromRecordUsing(fn ($record) => "Semester {$record->name} (" . ($record->academicYear->year ?? 'N/A') . ")")
                    ->required(),
                TextInput::make('title')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                Select::make('type')
                    ->options(['libur' => 'Libur', 'ujian' => 'Ujian', 'kegiatan' => 'Kegiatan', 'rapat' => 'Rapat'])
                    ->required(),
                DatePicker::make('start_date')
                    ->required(),
                DatePicker::make('end_date')
                    ->required(),
            ]);
    }
}
