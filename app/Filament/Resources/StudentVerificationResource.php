<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StudentVerificationResource\Pages;
use App\Models\StudentVerification;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class StudentVerificationResource extends Resource
{
    protected static ?string $model = StudentVerification::class;
    protected static ?string $navigationIcon = 'heroicon-o-identification';
    protected static ?string $navigationLabel = 'Verifikasi Mahasiswa';
    protected static ?string $navigationGroup = 'Manajemen';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('user_id')
                ->label('Pengguna')
                ->relationship('user', 'name')
                ->searchable()
                ->required(),
            Forms\Components\TextInput::make('nim')
                ->label('NIM')
                ->required(),
            Forms\Components\TextInput::make('university')
                ->label('Universitas')
                ->required(),
            Forms\Components\TextInput::make('faculty')
                ->label('Fakultas')
                ->nullable(),
            Forms\Components\TextInput::make('major')
                ->label('Jurusan')
                ->nullable(),
            Forms\Components\FileUpload::make('ktm_photo')
                ->label('Foto KTM')
                ->image()
                ->directory('verifications/ktm')
                ->nullable(),
            Forms\Components\Select::make('status')
                ->label('Status')
                ->options([
                    'pending' => 'Menunggu',
                    'approved' => 'Disetujui',
                    'rejected' => 'Ditolak',
                ])
                ->default('pending')
                ->required(),
            Forms\Components\Textarea::make('rejection_reason')
                ->label('Alasan Penolakan')
                ->nullable()
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('user.name')
                ->label('Nama')
                ->searchable(),
            Tables\Columns\TextColumn::make('nim')
                ->label('NIM')
                ->searchable(),
            Tables\Columns\TextColumn::make('university')
                ->label('Universitas'),
            Tables\Columns\ImageColumn::make('ktm_photo')
                ->label('KTM'),
            Tables\Columns\BadgeColumn::make('status')
                ->label('Status')
                ->colors([
                    'warning' => 'pending',
                    'success' => 'approved',
                    'danger' => 'rejected',
                ]),
            Tables\Columns\TextColumn::make('created_at')
                ->label('Tanggal')
                ->dateTime('d M Y'),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('status')
                ->options([
                    'pending' => 'Menunggu',
                    'approved' => 'Disetujui',
                    'rejected' => 'Ditolak',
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
            'index' => Pages\ListStudentVerifications::route('/'),
            'create' => Pages\CreateStudentVerification::route('/create'),
            'edit' => Pages\EditStudentVerification::route('/{record}/edit'),
        ];
    }
}