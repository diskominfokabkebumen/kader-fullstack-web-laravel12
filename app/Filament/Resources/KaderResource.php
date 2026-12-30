<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KaderResource\Pages;
use App\Models\Kader;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class KaderResource extends Resource
{
    protected static ?string $navigationGroup = 'Posyandu'; 
    protected static ?string $navigationLabel = 'Kader'; 
    protected static ?string $pluralModelLabel = 'Kader'; 

    protected static ?string $model = Kader::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                \Filament\Forms\Components\Section::make('Data Kader')
                    ->schema([
                        \Filament\Forms\Components\Grid::make(2)->schema([
                            \Filament\Forms\Components\TextInput::make('nik')
                                ->label('NIK')
                                ->required()
                                ->unique(ignoreRecord: true)
                                ->maxLength(16)
                                ->numeric(),

                            \Filament\Forms\Components\TextInput::make('nama')
                                ->label('Nama Lengkap')
                                ->required(),

                            \Filament\Forms\Components\TextInput::make('no_hp')
                                ->label('Nomor HP')
                                ->tel()
                                ->required(),

                            \Filament\Forms\Components\Select::make('posyandu_id')
                                ->label('Lokasi Posyandu')
                                ->relationship('posyandu', 'nama', function ($query) {
                                    $user = auth()->user();
                                    if ($user?->role !== 'super_admin' && $user?->puskesmas_id) {
                                        $query->where('puskesmas_id', $user->puskesmas_id);
                                    }
                                })
                                ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nama} - Desa {$record->desa->nama} ({$record->kategori})")
                                ->searchable()
                                ->preload()
                                ->required(),
                        ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Kader')
                    ->searchable(),

                Tables\Columns\TextColumn::make('no_hp')
                    ->label('No. HP'),

                Tables\Columns\TextColumn::make('posyandu.nama')
                    ->label('Posyandu'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('puskesmas_id')
                    ->label('Filter Puskesmas')
                    ->relationship('posyandu.puskesmas', 'nama_puskesmas')
                    ->searchable()
                    ->preload()
                    ->visible(fn () => auth()->user()?->role === 'super_admin'),
                Tables\Filters\SelectFilter::make('posyandu_id')
                    ->label('Filter Posyandu')
                    ->relationship('posyandu', 'nama')
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()->iconButton()->tooltip('Lihat'),
                Tables\Actions\EditAction::make()->iconButton()->tooltip('Edit'),
            ]);
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if ($user?->role === 'super_admin') {
            return $query;
        }

        if ($user?->puskesmas_id) {
            return $query->whereHas('posyandu', function ($q) use ($user) {
                $q->where('puskesmas_id', $user->puskesmas_id);
            });
        }

        return $query->whereRaw('1 = 0');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKaders::route('/'),
            'create' => Pages\CreateKader::route('/create'),
            'edit' => Pages\EditKader::route('/{record}/edit'),
        ];
    }
}