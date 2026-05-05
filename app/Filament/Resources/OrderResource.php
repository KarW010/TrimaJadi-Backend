<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;
    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationLabel = 'Pesanan';
    protected static ?string $navigationGroup = 'Transaksi';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('client_id')
                ->label('Client')
                ->relationship('client', 'name')
                ->searchable()
                ->required(),
            Forms\Components\Select::make('talent_id')
                ->label('Talent')
                ->relationship('talent', 'name')
                ->searchable()
                ->required(),
            Forms\Components\Select::make('service_id')
                ->label('Layanan')
                ->relationship('service', 'title')
                ->searchable()
                ->required(),
            Forms\Components\TextInput::make('amount')
                ->label('Total')
                ->numeric()
                ->prefix('Rp')
                ->required(),
            Forms\Components\DatePicker::make('deadline')
                ->label('Deadline'),
            Forms\Components\Select::make('status')
                ->label('Status')
                ->options([
                    'pending' => 'Menunggu',
                    'paid' => 'Dibayar',
                    'in_progress' => 'Dikerjakan',
                    'completed' => 'Selesai',
                    'cancelled' => 'Dibatalkan',
                    'disputed' => 'Dispute',
                ])
                ->default('pending')
                ->required(),
            Forms\Components\Textarea::make('notes')
                ->label('Catatan')
                ->nullable()
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('client.name')
                ->label('Client')
                ->searchable(),
            Tables\Columns\TextColumn::make('talent.name')
                ->label('Talent')
                ->searchable(),
            Tables\Columns\TextColumn::make('service.title')
                ->label('Layanan'),
            Tables\Columns\TextColumn::make('amount')
                ->label('Total')
                ->money('IDR'),
            Tables\Columns\BadgeColumn::make('status')
                ->label('Status')
                ->colors([
                    'warning' => 'pending',
                    'primary' => 'paid',
                    'info' => 'in_progress',
                    'success' => 'completed',
                    'danger' => fn ($state) => in_array($state, ['cancelled', 'disputed']),
                ]),
            Tables\Columns\TextColumn::make('deadline')
                ->label('Deadline')
                ->date('d M Y'),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('status')
                ->options([
                    'pending' => 'Menunggu',
                    'paid' => 'Dibayar',
                    'in_progress' => 'Dikerjakan',
                    'completed' => 'Selesai',
                    'cancelled' => 'Dibatalkan',
                    'disputed' => 'Dispute',
                ]),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make(),
            ]),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}