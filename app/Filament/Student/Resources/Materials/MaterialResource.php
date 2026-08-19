<?php

namespace App\Filament\Student\Resources\Materials;

use App\Filament\Student\Resources\Materials\Pages\ManageMaterials;
use App\Models\Material;
use App\Models\MaterialProgress;
use BackedEnum;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class MaterialResource extends Resource
{
    protected static ?string $model = Material::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static \UnitEnum|string|null $navigationGroup = 'Pembelajaran';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Materi Belajar';

    protected static ?string $modelLabel = 'Materi';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        $studentId = Auth::user()->student?->id ?? null;

        return parent::getEloquentQuery()
            ->with(['classSubjectTeacher.subject', 'materialCategory'])
            ->where('status', 'published')
            ->whereHas('classSubjectTeacher.classroom.students', function ($q) use ($studentId) {
                $q->where('students.id', $studentId);
            });
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Materi')
                    ->schema([
                        TextEntry::make('title')->label('Judul'),
                        TextEntry::make('classSubjectTeacher.subject.name')->label('Mata Pelajaran'),
                        TextEntry::make('materialCategory.name')->label('Kategori Bab'),
                    ])->columns(2),
                Section::make('Konten')
                    ->schema([
                        TextEntry::make('content')
                            ->label('')
                            ->html()
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('classSubjectTeacher.subject.name')->label('Mata Pelajaran')->sortable(),
                TextColumn::make('materialCategory.name')->label('Kategori')->sortable(),
                TextColumn::make('title')->label('Judul')->searchable(),
                TextColumn::make('published_at')->label('Dipublikasi Pada')->dateTime()->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make()
                    ->after(function (Material $record) {
                        $studentId = Auth::user()->student?->id ?? null;
                        if ($studentId) {
                            MaterialProgress::firstOrCreate(
                                ['material_id' => $record->id, 'student_id' => $studentId],
                                ['is_completed' => true, 'read_at' => now()]
                            );
                        }
                    }),
            ])
            ->toolbarActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageMaterials::route('/'),
        ];
    }
}
