<?php

namespace App\Filament\Student\Resources\ReportCards\Tables;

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
                $studentId = \Illuminate\Support\Facades\Auth::user()->student?->id ?? null;
                return $query->where('student_id', $studentId)
                             ->where('status', 'final')
                             ->with(['semester', 'classroom']);
            })
            ->columns([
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
                TextColumn::make('generated_at')
                    ->label('Tanggal Terbit')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                \Filament\Tables\Actions\Action::make('cetak_pdf')
                    ->label('Unduh PDF')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('primary')
                    // Nanti kita tambahkan route PDF
                    // ->url(fn ($record) => route('report_card.pdf', $record))
                    ->openUrlInNewTab(),
            ])
            ->bulkActions([
                //
            ]);
    }
}
