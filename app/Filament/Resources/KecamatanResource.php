<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KecamatanResource\Pages;
use App\Models\Kecamatan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class KecamatanResource extends Resource
{
    protected static ?string $navigationGroup = 'Wilayah'; 
    protected static ?string $navigationLabel = 'Kecamatan';
    protected static ?string $pluralModelLabel = 'Kecamatan'; 

    protected static ?string $model = Kecamatan::class;

    protected static ?string $navigationIcon = 'heroicon-o-map';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('nama')
                    ->label('Nama Kecamatan')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Kecamatan')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('desas_count')
                    ->label('Jml Desa')
                    ->counts('desas')
                    ->sortable(),
                Tables\Columns\TextColumn::make('puskesmas_count')
                    ->label('Jml Puskesmas')
                    ->counts('puskesmas')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->actions([
                // Tombol Edit (Hanya Ikon + Tooltip)
                Tables\Actions\EditAction::make()->iconButton()->tooltip("Edit")
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKecamatans::route('/'),
            'create' => Pages\CreateKecamatan::route('/create'),
            'edit' => Pages\EditKecamatan::route('/{record}/edit'),
        ];
    }


    // Mengizinkan Admin & Super Admin melihat daftar Kecamatan
    public static function canViewAny(): bool
    {
        return in_array(auth()->user()?->role, ['super_admin', 'admin']);
    }

    // HANYA Super Admin yang bisa tambah Kecamatan
    public static function canCreate(): bool
    {
        return auth()->user()?->role === 'super_admin';
    }

    // HANYA Super Admin yang bisa edit Kecamatan
    public static function canEdit($record): bool
    {
        return auth()->user()?->role === 'super_admin';
    }

    // HANYA Super Admin yang bisa hapus Kecamatan
    public static function canDelete($record): bool
    {
        return auth()->user()?->role === 'super_admin';
    }
}