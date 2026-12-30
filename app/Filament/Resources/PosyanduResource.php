<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PosyanduResource\Pages;
use App\Models\Posyandu;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PosyanduResource extends Resource
{
    protected static ?string $model = Posyandu::class;

    protected static ?string $navigationIcon = 'heroicon-o-home-modern';

    protected static ?string $navigationGroup = 'Posyandu';

    protected static ?string $pluralModelLabel = 'Posyandu';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama')
                    ->label('Nama Posyandu')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Select::make('desa_id')
                    ->label('Desa / Kelurahan')
                    ->relationship('desa', 'nama', function ($query) {
                        $user = auth()->user();
                        if ($user?->role !== 'super_admin' && $user?->puskesmas_id) {
                            $puskesmas = \App\Models\Puskesmas::find($user->puskesmas_id);
                            if ($puskesmas) {
                                $query->where('kecamatan_id', $puskesmas->kecamatan_id);
                            }
                        }
                    })
                    ->searchable()
                    ->preload()
                    ->required(),

                Forms\Components\Select::make('puskesmas_id')
                    ->label('Puskesmas Binaan')
                    ->relationship('puskesmas', 'nama_puskesmas')
                    ->searchable()
                    ->preload()
                    ->required(fn () => auth()->user()?->role === 'super_admin')
                    ->visible(fn () => auth()->user()?->role === 'super_admin'),

                Forms\Components\Textarea::make('alamat')
                    ->label('Alamat')
                    ->columnSpanFull(),

                Forms\Components\Grid::make(2)
                    ->schema([
                        Forms\Components\TextInput::make('latitude')
                            ->label('Latitude (Lintang)')
                            ->rules(['numeric'])
                            ->placeholder('-7.6688')
                            ->helperText('Contoh: -7.6688 (diambil dari Google Maps)'),
                        
                        Forms\Components\TextInput::make('longitude')
                            ->label('Longitude (Bujur)')
                            ->rules(['numeric'])
                            ->placeholder('109.6517')
                            ->helperText('Contoh: 109.6517 (diambil dari Google Maps)'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Posyandu')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('desa.nama')
                    ->label('Desa / Kelurahan')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('puskesmas.nama_puskesmas')
                    ->label('Puskesmas Binaan')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('alamat')
                    ->label('Alamat')
                    ->limit(40)
                    ->placeholder('-'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('puskesmas_id')
                    ->label('Filter Puskesmas')
                    ->relationship('puskesmas', 'nama_puskesmas')
                    ->searchable()
                    ->preload()
                    ->visible(fn () => auth()->user()?->role === 'super_admin'),
                Tables\Filters\SelectFilter::make('desa_id')
                    ->label('Filter Desa')
                    ->relationship('desa', 'nama', function ($query) {
                        $user = auth()->user();
                        if ($user?->role !== 'super_admin' && $user?->puskesmas_id) {
                            $puskesmas = \App\Models\Puskesmas::find($user->puskesmas_id);
                            if ($puskesmas) {
                                $query->where('kecamatan_id', $puskesmas->kecamatan_id);
                            }
                        }
                    })
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->iconButton()->tooltip("Edit"),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        // Admin Dinkes -> Lihat semua Posyandu
        if ($user?->role === 'super_admin') {
            return $query;
        }

        // Admin Puskesmas & Kader -> Hanya lihat Posyandu di Puskesmas-nya
        if ($user?->puskesmas_id) {
            return $query->where('puskesmas_id', $user->puskesmas_id);
        }

        return $query->whereRaw('1 = 0');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPosyandus::route('/'),
        ];
    }
}