<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MasterPenyakitResource\Pages;
use App\Filament\Resources\MasterPenyakitResource\RelationManagers;
use App\Models\MasterPenyakit;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MasterPenyakitResource extends Resource
{
    protected static ?string $model = MasterPenyakit::class;

    protected static ?string $navigationIcon = 'heroicon-o-bug-ant';
    
    protected static ?string $navigationGroup = 'Data Master';
    
    protected static ?string $modelLabel = 'Penyakit';
    
    protected static ?string $pluralModelLabel = 'Penyakit';
    
    protected static ?string $navigationLabel = 'Penyakit';

    public static function canViewAny(): bool
    {
        return auth()->user()?->role === 'super_admin';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('kode_icd10')
                    ->label('Kode ICD-10')
                    ->maxLength(255),
                Forms\Components\TextInput::make('nama')
                    ->label('Nama Penyakit')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('kategori')
                    ->label('Kategori Penyakit')
                    ->options([
                        'Menular' => 'Penyakit Menular',
                        'Tidak Menular' => 'Penyakit Tidak Menular',
                        'Bawaan' => 'Penyakit Bawaan / Keturunan',
                        'Gizi' => 'Gangguan Gizi',
                    ]),
                Forms\Components\Select::make('urgensi')
                    ->label('Tingkat Urgensi / Bahaya')
                    ->options([
                        'Rendah' => 'Rendah (Rawat Jalan Biasa)',
                        'Sedang' => 'Sedang (Perlu Perhatian Khusus)',
                        'Tinggi' => 'Tinggi (Rujukan Segera)',
                    ]),
                Forms\Components\Textarea::make('deskripsi')
                    ->label('Deskripsi Penyakit')
                    ->columnSpanFull()
                    ->maxLength(1000),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kode_icd10')
                    ->label('Kode ICD-10')
                    ->searchable(),
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Penyakit')
                    ->searchable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('kategori')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Menular' => 'danger',
                        'Tidak Menular' => 'success',
                        'Bawaan' => 'warning',
                        'Gizi' => 'info',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('urgensi')
                    ->label('Urgensi')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Rendah' => 'success',
                        'Sedang' => 'warning',
                        'Tinggi' => 'danger',
                        default => 'gray',
                    }),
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
            'index' => Pages\ListMasterPenyakits::route('/'),
            'create' => Pages\CreateMasterPenyakit::route('/create'),
            'edit' => Pages\EditMasterPenyakit::route('/{record}/edit'),
        ];
    }
}
