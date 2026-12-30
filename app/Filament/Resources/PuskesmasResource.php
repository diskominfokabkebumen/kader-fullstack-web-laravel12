<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PuskesmasResource\Pages;
use App\Models\Puskesmas;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PuskesmasResource extends Resource
{
    protected static ?string $model = Puskesmas::class;
    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';
    protected static ?string $navigationGroup = 'Data Master';
    protected static ?string $navigationLabel = 'Puskesmas';

    public static function canViewAny(): bool
    {
        return auth()->user()?->role === 'super_admin';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_puskesmas')
                    ->label('Nama Puskesmas')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Select::make('kecamatan_id')
                    ->label('Kecamatan')
                    ->relationship('kecamatan', 'nama')
                    ->searchable()
                    ->preload()
                    ->required(),

                Forms\Components\Textarea::make('alamat')
                    ->label('Alamat Puskesmas')
                    ->columnSpanFull(),
                    
                Forms\Components\TextInput::make('latitude')
                    ->label('Latitude')
                    ->numeric(),
                    
                Forms\Components\TextInput::make('longitude')
                    ->label('Longitude')
                    ->numeric(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_puskesmas')
                    ->label('Nama Puskesmas')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('kecamatan.nama')
                    ->label('Kecamatan')
                    ->sortable(),

                Tables\Columns\TextColumn::make('alamat')
                    ->label('Alamat')
                    ->limit(30),
            ])
            ->actions([
                // Edit langsung di Pop-up Modal!
                Tables\Actions\EditAction::make()->iconButton()->tooltip("Edit")
                    ->modalHeading('Edit Data Puskesmas'),
            ]);
    }
    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
{
    $query = parent::getEloquentQuery();
    $user = auth()->user();

    if ($user->role === 'super_admin') {
        return $query;
    }

    // Admin Puskesmas cuma lihat data Puskesmas tempat dia bertugas
    return $query->where('id', $user->puskesmas_id);
}

    public static function getPages(): array
    {
        return [
            // Cukup route index, create & edit otomatis jadi Pop-up di tabel!
            'index' => Pages\ListPuskesmas::route('/'),
        ];
    }
}