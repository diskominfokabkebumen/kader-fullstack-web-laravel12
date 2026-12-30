<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JadwalPosyanduResource\Pages;
use App\Models\JadwalPosyandu;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class JadwalPosyanduResource extends Resource
{
    protected static ?string $navigationGroup = 'Jadwal & Kegiatan'; 
    protected static ?string $navigationLabel = 'Jadwal Posyandu'; 
    protected static ?string $pluralModelLabel = 'Jadwal Posyandu'; 

    protected static ?string $model = JadwalPosyandu::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('posyandu_id')
                    ->label('Posyandu')
                    ->relationship('posyandu', 'nama', function ($query) {
                        $user = auth()->user();
                        if ($user?->role !== 'super_admin' && $user?->puskesmas_id) {
                            $query->where('puskesmas_id', $user->puskesmas_id);
                        }
                    })
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('minggu_ke')
                    ->label('Minggu Ke-')
                    ->options([
                        1 => 'Minggu ke-1',
                        2 => 'Minggu ke-2',
                        3 => 'Minggu ke-3',
                        4 => 'Minggu ke-4',
                        5 => 'Minggu ke-5',
                    ])
                    ->required(),

                Select::make('hari')
                    ->label('Hari')
                    ->options([
                        'Senin' => 'Senin',
                        'Selasa' => 'Selasa',
                        'Rabu' => 'Rabu',
                        'Kamis' => 'Kamis',
                        'Jumat' => 'Jumat',
                        'Sabtu' => 'Sabtu',
                        'Minggu' => 'Minggu',
                    ])
                    ->required(),

                TimePicker::make('waktu_mulai')
                    ->label('Waktu Mulai')
                    ->seconds(false),

                TimePicker::make('waktu_selesai')
                    ->label('Waktu Selesai')
                    ->seconds(false),

                Select::make('status')
                    ->label('Status Kegiatan')
                    ->options([
                        'Aktif' => 'Aktif (Berjalan Rutin)',
                        'Nonaktif' => 'Nonaktif (Sementara Libur)',
                    ])
                    ->default('Aktif')
                    ->required(),

                Textarea::make('kegiatan')
                    ->label('Keterangan Kegiatan')
                    ->placeholder('Contoh: Penimbangan Balita, Pemberian Vitamin A, dan Imunisasi')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('posyandu.nama')
                    ->label('Posyandu')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('jadwal')
                    ->label('Jadwal Bulan Ini')
                    ->getStateUsing(function ($record) {
                        $englishDay = match($record->hari) {
                            'Senin' => 'Monday',
                            'Selasa' => 'Tuesday',
                            'Rabu' => 'Wednesday',
                            'Kamis' => 'Thursday',
                            'Jumat' => 'Friday',
                            'Sabtu' => 'Saturday',
                            'Minggu' => 'Sunday',
                            default => 'Monday'
                        };
                        $nth = ['first', 'second', 'third', 'fourth', 'fifth'][$record->minggu_ke - 1] ?? 'first';
                        
                        \Carbon\Carbon::setLocale('id');
                        $date = \Carbon\Carbon::parse("{$nth} {$englishDay} of this month");
                        
                        return $date->translatedFormat('d F Y') . " ({$record->hari}, Minggu Ke-{$record->minggu_ke})";
                    })
                    ->sortable(['minggu_ke', 'hari']),

                Tables\Columns\TextColumn::make('waktu_mulai')
                    ->label('Jam')
                    ->time('H:i'),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Mendatang' => 'info',
                        'Selesai' => 'success',
                        'Dibatalkan' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->iconButton()->tooltip("Edit"),
                Tables\Actions\DeleteAction::make()->iconButton()->tooltip("Hapus"),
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
            'index' => Pages\ListJadwalPosyandus::route('/'),
            'create' => Pages\CreateJadwalPosyandu::route('/create'),
            'edit' => Pages\EditJadwalPosyandu::route('/{record}/edit'),
        ];
    }
}