<?php

namespace App\Filament\Student\Resources\Bills\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class BillsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function ($query) {
                // Hanya tagihan milik student login
                $studentId = auth()->user()->student?->id;
                if ($studentId) {
                    $query->where('student_id', $studentId);
                } else {
                    $query->where('student_id', 0); // Hide if not student
                }
                $query->with(['billingType', 'academicYear']);
            })
            ->columns([
                TextColumn::make('billingType.name')
                    ->label('Jenis Tagihan')
                    ->sortable(),
                TextColumn::make('period')
                    ->label('Periode')
                    ->searchable(),
                TextColumn::make('amount')
                    ->label('Tagihan')
                    ->money('IDR', locale: 'id')
                    ->sortable(),
                TextColumn::make('late_fee')
                    ->label('Denda')
                    ->money('IDR', locale: 'id')
                    ->sortable(),
                TextColumn::make('due_date')
                    ->label('Jatuh Tempo')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'unpaid' => 'danger',
                        'partial' => 'warning',
                        'paid' => 'success',
                        'overdue' => 'danger',
                        'cancelled' => 'gray',
                        default => 'gray',
                    }),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                \Filament\Tables\Actions\Action::make('pay_gateway')
                    ->label('Bayar (Gateway)')
                    ->icon('heroicon-o-credit-card')
                    ->color('primary')
                    ->visible(fn ($record) => in_array($record->status, ['unpaid', 'overdue', 'partial']))
                    ->action(function ($record) {
                        $midtrans = new \App\Services\MidtransService();
                        $snapToken = $midtrans->createSnapToken($record);
                        
                        if ($snapToken) {
                            // Redirect ke midtrans redirect url atau tampilkan snap (kita redirect ke URL snap untuk kemudahan)
                            // $snapToken adalah object, butuh get redirect_url atau token
                            return redirect("https://app.sandbox.midtrans.com/snap/v3/redirection/" . $snapToken);
                        } else {
                            \Filament\Notifications\Notification::make()
                                ->title('Gagal mendapatkan token pembayaran.')
                                ->danger()
                                ->send();
                        }
                    }),
                \Filament\Tables\Actions\Action::make('pay_manual')
                    ->label('Upload Bukti')
                    ->icon('heroicon-o-document-arrow-up')
                    ->color('warning')
                    ->visible(fn ($record) => in_array($record->status, ['unpaid', 'overdue', 'partial']))
                    ->form([
                        \Filament\Forms\Components\TextInput::make('amount_paid')
                            ->label('Nominal Dibayar')
                            ->required()
                            ->numeric()
                            ->default(fn ($record) => $record->amount + $record->late_fee),
                        \Filament\Forms\Components\FileUpload::make('proof_file_path')
                            ->label('Bukti Transfer')
                            ->image()
                            ->directory('payment-proofs')
                            ->required(),
                    ])
                    ->action(function (array $data, $record) {
                        \App\Models\Payment::create([
                            'bill_id' => $record->id,
                            'amount_paid' => $data['amount_paid'],
                            'method' => 'transfer_manual',
                            'proof_file_path' => $data['proof_file_path'],
                            'status' => 'pending',
                        ]);
                        \Filament\Notifications\Notification::make()
                            ->title('Bukti transfer berhasil diupload. Menunggu verifikasi admin.')
                            ->success()
                            ->send();
                    })
            ])
            ->toolbarActions([]);
    }
}
