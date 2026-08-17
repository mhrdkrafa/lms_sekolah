<?php

namespace App\Filament\Resources\BillingTypes\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class BillingTypesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Tagihan')
                    ->searchable(),
                TextColumn::make('amount')
                    ->label('Nominal Default')
                    ->money('IDR', locale: 'id')
                    ->sortable(),
                IconColumn::make('is_recurring')
                    ->label('Rutin')
                    ->boolean(),
                TextColumn::make('due_date_day')
                    ->label('Jatuh Tempo')
                    ->formatStateUsing(fn ($state) => $state ? "Tgl $state" : '-')
                    ->sortable(),
                TextColumn::make('late_fee_type')
                    ->label('Tipe Denda')
                    ->formatStateUsing(fn ($state) => match($state) {
                        'flat' => 'Flat',
                        'percentage' => 'Persentase',
                        default => '-',
                    })
                    ->badge()
                    ->color('warning'),
                TextColumn::make('late_fee_amount')
                    ->label('Besaran Denda')
                    ->formatStateUsing(function ($state, $record) {
                        if (!$state) return '-';
                        if ($record->late_fee_type === 'percentage') return $state . '%';
                        return 'Rp ' . number_format($state, 0, ',', '.');
                    })
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
