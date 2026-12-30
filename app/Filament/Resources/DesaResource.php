<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DesaResource\Pages;
use App\Models\Desa;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DesaResource extends Resource
{
    protected static ?string $navigationGroup = 'Wilayah'; 
    protected static ?string $navigationLabel = 'Desa'; 
    protected static ?string $pluralModelLabel = 'Desa'; 

    protected static ?string $model = Desa::class;

    protected static ?string $navigationIcon = 'heroicon-o-map-pin';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('kecamatan_id')
                    ->label('Kecamatan')
                    ->relationship('kecamatan', 'nama')
                    ->searchable()
                    ->preload()
                    ->createOptionForm([
                        TextInput::make('nama')
                            ->label('Nama Kecamatan')
                            ->placeholder('Contoh: Prembun')
                            ->required(),
                    ])
                    ->required(),

                TextInput::make('nama')
                    ->label('Nama Desa / Kelurahan')
                    ->placeholder('Masukkan nama desa')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kecamatan.nama')
                    ->label('Kecamatan')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Desa')
                    ->searchable()
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('posyandus_count')
                    ->label('Jml Posyandu')
                    ->counts('posyandus')
                    ->sortable(),

                Tables\Columns\TextColumn::make('pasiens_count')
                    ->label('Jml Pasien')
                    ->counts('pasiens')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('kecamatan_id')
                    ->label('Filter Kecamatan')
                    ->relationship('kecamatan', 'nama')
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                // Tombol Edit (Hanya Ikon + Tooltip Teks)
                Tables\Actions\EditAction::make()->iconButton()->tooltip("Edit")
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDesas::route('/'),
            'create' => Pages\CreateDesa::route('/create'),
            'edit' => Pages\EditDesa::route('/{record}/edit'),
        ];
    }

    // Hak Akses Desa
    public static function canViewAny(): bool
    {
        return in_array(auth()->user()?->role, ['super_admin', 'admin']);
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->role === 'super_admin';
    }

    public static function canEdit($record): bool
    {
        return auth()->user()?->role === 'super_admin';
    }

    public static function canDelete($record): bool
    {
        return auth()->user()?->role === 'super_admin';
    }
}