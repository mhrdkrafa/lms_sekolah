<?php

namespace App\Filament\Teacher\Resources\Attendances;

use App\Filament\Teacher\Resources\Attendances\Pages\CreateAttendance;
use App\Filament\Teacher\Resources\Attendances\Pages\EditAttendance;
use App\Filament\Teacher\Resources\Attendances\Pages\ListAttendances;
use App\Filament\Teacher\Resources\Attendances\Schemas\AttendanceForm;
use App\Filament\Teacher\Resources\Attendances\Tables\AttendancesTable;
use App\Models\Attendance;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AttendanceResource extends Resource
{
    protected static ?string $model = Attendance::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?string $navigationLabel = 'Presensi Siswa';

    protected static ?string $modelLabel = 'Presensi';

    public static function form(Schema $schema): Schema
    {
        return AttendanceForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AttendancesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAttendances::route('/'),
            'create' => CreateAttendance::route('/create'),
            'edit' => EditAttendance::route('/{record}/edit'),
            'take' => Pages\TakeAttendance::route('/take'),
        ];
    }
}
