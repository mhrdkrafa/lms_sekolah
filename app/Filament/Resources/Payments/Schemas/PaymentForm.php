<?php

namespace App\Filament\Resources\Payments\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('bill_id')
                    ->label('Tagihan (Bill)')
                    ->relationship('bill', 'id')
                    ->getOptionLabelFromRecordUsing(fn (\App\Models\Bill $record) => $record->billingType->name . ' - ' . $record->student->user->name)
                    ->searchable()
                    ->required(),
                TextInput::make('amount_paid')
                    ->label('Nominal Dibayar')
                    ->required()
                    ->numeric()
                    ->prefix('Rp'),
                Select::make('method')
                    ->label('Metode Pembayaran')
                    ->options([
                        'va' => 'Virtual Account',
                        'qris' => 'QRIS',
                        'ewallet' => 'E-Wallet',
                        'transfer_manual' => 'Transfer Manual',
                        'cash' => 'Cash',
                    ])
                    ->required(),
                TextInput::make('payment_gateway_ref')
                    ->label('Referensi Gateway')
                    ->disabled(),
                \Filament\Forms\Components\FileUpload::make('proof_file_path')
                    ->label('Bukti Transfer')
                    ->image()
                    ->directory('payment-proofs')
                    ->visibility('public')
                    ->openable()
                    ->downloadable(),
                Select::make('status')
                    ->label('Status Pembayaran')
                    ->options([
                        'pending' => 'Pending (Menunggu Verifikasi)',
                        'verified' => 'Terverifikasi',
                        'rejected' => 'Ditolak'
                    ])
                    ->default('pending')
                    ->required(),
                DateTimePicker::make('paid_at')
                    ->label('Tanggal Bayar')
                    ->default(now()),
                Select::make('verified_by')
                    ->label('Diverifikasi Oleh')
                    ->relationship('verifiedBy', 'name')
                    ->disabled(),
                DateTimePicker::make('verified_at')
                    ->label('Tanggal Verifikasi')
                    ->disabled(),
                Textarea::make('rejection_note')
                    ->label('Catatan Penolakan (Jika ditolak)')
                    ->columnSpanFull(),
            ]);
    }
}
