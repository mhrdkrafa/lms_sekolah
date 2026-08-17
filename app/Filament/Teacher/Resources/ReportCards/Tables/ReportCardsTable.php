<?php

namespace App\Filament\Teacher\Resources\ReportCards\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ReportCardsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function ($query) {
                return $query->with(['student.user', 'semester', 'classroom', 'finalizedBy']);
            })
            ->columns([
                TextColumn::make('student.user.name')
                    ->label('Siswa')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('semester.name')
                    ->label('Semester')
                    ->sortable(),
                TextColumn::make('classroom.name')
                    ->label('Kelas')
                    ->sortable(),
                TextColumn::make('rank_in_class')
                    ->label('Peringkat')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'warning',
                        'final' => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('generated_at')
                    ->label('Dibuat Pada')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                TextColumn::make('finalizedBy.name')
                    ->label('Divalidasi Oleh')
                    ->sortable(),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('classroom_id')
                    ->label('Kelas')
                    ->options(function () {
                        $teacherId = \Illuminate\Support\Facades\Auth::user()->teacher?->id ?? null;
                        return \App\Models\Classroom::where('homeroom_teacher_id', $teacherId)->pluck('name', 'id');
                    }),
            ])
            ->headerActions([
                \Filament\Tables\Actions\Action::make('generate_report_cards')
                    ->label('Generate Rapor Kelas')
                    ->icon('heroicon-o-cpu-chip')
                    ->color('primary')
                    ->form([
                        \Filament\Forms\Components\Select::make('classroom_id')
                            ->label('Pilih Kelas')
                            ->options(function () {
                                $teacherId = \Illuminate\Support\Facades\Auth::user()->teacher?->id ?? null;
                                return \App\Models\Classroom::where('homeroom_teacher_id', $teacherId)->pluck('name', 'id');
                            })
                            ->required(),
                        \Filament\Forms\Components\Select::make('semester_id')
                            ->label('Pilih Semester')
                            ->relationship('semester', 'name')
                            ->required(),
                    ])
                    ->action(function (array $data) {
                        $service = new \App\Services\GradingService();
                        $count = $service->generateClassReportCards(
                            $data['classroom_id'],
                            $data['semester_id'],
                            \Illuminate\Support\Facades\Auth::id()
                        );
                        \Filament\Notifications\Notification::make()
                            ->title("Berhasil generate $count rapor siswa")
                            ->success()
                            ->send();
                    }),
            ])
            ->recordActions([
                \Filament\Tables\Actions\Action::make('finalisasi')
                    ->label('Finalisasi')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => $record->status === 'draft')
                    ->action(function ($record) {
                        $record->update([
                            'status' => 'final',
                            'finalized_by' => \Illuminate\Support\Facades\Auth::id(),
                        ]);
                        \Filament\Notifications\Notification::make()->title('Rapor di-finalisasi')->success()->send();
                    }),
                \Filament\Tables\Actions\Action::make('cetak_pdf')
                    ->label('Cetak PDF')
                    ->icon('heroicon-o-printer')
                    ->color('info')
                    // Nanti kita tambahkan route PDF
                    // ->url(fn ($record) => route('report_card.pdf', $record))
                    ->openUrlInNewTab(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
