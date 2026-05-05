<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransactionResource\Pages;
use App\Models\Transaction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TransactionResource extends Resource
{
    protected static ?string $model = Transaction::class;
    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $navigationLabel = 'Transaksi';
    protected static ?string $navigationGroup = 'Transaksi';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('order_id')
                ->label('Pesanan')
                ->relationship('order', 'id')
                ->searchable()
                ->required(),
            Forms\Components\Select::make('user_id')
                ->label('Pengguna')
                ->relationship('user', 'name')
                ->searchable()
                ->required(),
            Forms\Components\Select::make('type')
                ->label('Tipe')
                ->options([
                    'payment' => 'Pembayaran',
                    'release' => 'Pencairan',
                    'refund' => 'Refund',
                    'withdrawal' => 'Penarikan',
                ])
                ->required(),
            Forms\Components\TextInput::make('amount')
                ->label('Jumlah')
                ->numeric()
                ->prefix('Rp')
                ->required(),
            Forms\Components\Select::make('status')
                ->label('Status')
                ->options([
                    'pending' => 'Menunggu',
                    'success' => 'Berhasil',
                    'failed' => 'Gagal',
                ])
                ->default('pending'),
            Forms\Components\FileUpload::make('payment_proof')
                ->label('Bukti Pembayaran')
                ->image()
                ->directory('transactions/proofs')
                ->nullable(),
            Forms\Components\Textarea::make('notes')
                ->label('Catatan')
                ->nullable()
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('order_id')
                ->label('ID Pesanan'),
            Tables\Columns\TextColumn::make('user.name')
                ->label('Pengguna')
                ->searchable(),
            Tables\Columns\BadgeColumn::make('type')
                ->label('Tipe')
                ->colors([
                    'primary' => 'payment',
                    'success' => 'release',
                    'warning' => 'refund',
                    'info' => 'withdrawal',
                ]),
            Tables\Columns\TextColumn::make('amount')
                ->label('Jumlah')
                ->money('IDR'),
            Tables\Columns\BadgeColumn::make('status')
                ->label('Status')
                ->colors([
                    'warning' => 'pending',
                    'success' => 'success',
                    'danger' => 'failed',
                ]),
            Tables\Columns\TextColumn::make('created_at')
                ->label('Tanggal')
                ->dateTime('d M Y'),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('type')
                ->options([
                    'payment' => 'Pembayaran',
                    'release' => 'Pencairan',
                    'refund' => 'Refund',
                    'withdrawal' => 'Penarikan',
                ]),
            Tables\Filters\SelectFilter::make('status')
                ->options([
                    'pending' => 'Menunggu',
                    'success' => 'Berhasil',
                    'failed' => 'Gagal',
                ]),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTransactions::route('/'),
            'create' => Pages\CreateTransaction::route('/create'),
            'edit' => Pages\EditTransaction::route('/{record}/edit'),
        ];
    }
}