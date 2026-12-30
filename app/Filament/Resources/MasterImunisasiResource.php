<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MasterImunisasiResource\Pages;
use App\Filament\Resources\MasterImunisasiResource\RelationManagers;
use App\Models\MasterImunisasi;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MasterImunisasiResource extends Resource
{
    protected static ?string $model = MasterImunisasi::class;

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';

    protected static ?string $navigationGroup = 'Data Master';
    protected static ?string $modelLabel = 'Imunisasi';
    protected static ?string $pluralModelLabel = 'Imunisasi';
    protected static ?string $navigationLabel = 'Imunisasi';

    public static function canViewAny(): bool
    {
        return auth()->user()?->role === 'super_admin';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama')
                    ->label('Nama Vaksin / Imunisasi')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('kategori')
                    ->label('Kategori')
                    ->options([
                        'Dasar' => 'Imunisasi Dasar (Wajib)',
                        'Lanjutan' => 'Imunisasi Lanjutan',
                        'Tambahan' => 'Imunisasi Tambahan',
                    ]),
                Forms\Components\TextInput::make('usia_min')
                    ->label('Usia Minimal (Bulan)')
                    ->numeric(),
                Forms\Components\TextInput::make('usia_max')
                    ->label('Usia Maksimal (Bulan)')
                    ->numeric(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Vaksin / Imunisasi')
                    ->searchable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('kategori')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Dasar' => 'success',
                        'Lanjutan' => 'warning',
                        'Tambahan' => 'info',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('usia_min')
                    ->label('Min (Bulan)')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('usia_max')
                    ->label('Max (Bulan)')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMasterImunisasis::route('/'),
            'create' => Pages\CreateMasterImunisasi::route('/create'),
            'edit' => Pages\EditMasterImunisasi::route('/{record}/edit'),
        ];
    }
}
