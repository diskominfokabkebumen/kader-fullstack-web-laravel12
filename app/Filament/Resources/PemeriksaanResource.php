<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PemeriksaanResource\Pages;
use App\Models\Pemeriksaan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Hidden;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PemeriksaanResource extends Resource
{
    protected static ?string $model = Pemeriksaan::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationLabel = 'Pemeriksaan';
    protected static ?string $pluralModelLabel = 'Pemeriksaan';
    protected static ?string $navigationGroup = 'Posyandu';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Otomatis mengambil ID Kader/User yang sedang login (Tidak ada input manual)
                Hidden::make('user_id')
                    ->default(fn () => auth()->id())
                    ->required(),

                Forms\Components\Select::make('pasien_id')
                    ->label('Nama Pasien')
                    ->relationship('pasien', 'nama', function ($query) {
                        $user = auth()->user();
                        if ($user?->role === 'kader' && $user?->posyandu_id) {
                            $query->where('posyandu_id', $user->posyandu_id);
                        } elseif ($user?->role !== 'super_admin' && $user?->puskesmas_id) {
                            $query->whereHas('posyandu', function ($q) use ($user) {
                                $q->where('puskesmas_id', $user->puskesmas_id);
                            });
                        }
                    })
                    ->searchable()
                    ->preload()
                    ->required()
                    ->live(),

                Forms\Components\DatePicker::make('tanggal_pemeriksaan')
                    ->label('Tanggal Pemeriksaan')
                    ->default(now())
                    ->required(),

                Forms\Components\Grid::make(2)
                    ->schema([
                        Forms\Components\TextInput::make('berat_badan')
                            ->label('Berat Badan (kg)')
                            ->numeric()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Forms\Get $get, Forms\Set $set) => static::calculateGizi($get, $set))
                            ->required(),

                        Forms\Components\TextInput::make('tinggi_badan')
                            ->label('Tinggi Badan (cm)')
                            ->numeric()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Forms\Get $get, Forms\Set $set) => static::calculateGizi($get, $set))
                            ->required(),

                        Forms\Components\TextInput::make('lingkar_kepala')
                            ->label('Lingkar Kepala (cm)')
                            ->numeric()
                            ->visible(fn (Forms\Get $get) => \App\Models\Pasien::find($get('pasien_id'))?->kategori_otomatis === 'Balita'),
                            
                        Forms\Components\Select::make('penyakits')
                            ->label('Penyakit Terdeteksi (Opsional)')
                            ->relationship('penyakits', 'nama')
                            ->multiple()
                            ->preload()
                            ->columnSpanFull(),
                            
                        Forms\Components\Select::make('status_gizi')
                            ->label('Status Gizi (Otomatis)')
                            ->options([
                                'Normal' => 'Normal',
                                'Gizi Kurang' => 'Gizi Kurang',
                                'Gizi Buruk' => 'Gizi Buruk',
                                'Overweight' => 'Overweight',
                                'Stunting' => 'Stunting',
                            ])
                            ->visible(fn (Forms\Get $get) => \App\Models\Pasien::find($get('pasien_id'))?->kategori_otomatis === 'Balita'),

                        Forms\Components\Select::make('indikasi_stunting')
                            ->label('Indikasi Stunting? (Otomatis)')
                            ->options([
                                'Ya' => 'Ya, Terindikasi Stunting',
                                'Tidak' => 'Tidak Stunting',
                            ])
                            ->visible(fn (Forms\Get $get) => \App\Models\Pasien::find($get('pasien_id'))?->kategori_otomatis === 'Balita'),
                            
                        Forms\Components\Textarea::make('catatan_kader')
                            ->label('Catatan Pemeriksaan')
                            ->columnSpanFull(),
                            
                        Forms\Components\Select::make('sedang_hamil')
                            ->label('Apakah Sedang Hamil?')
                            ->options([
                                'Ya' => 'Ya, Sedang Hamil',
                                'Tidak' => 'Tidak',
                            ])
                            ->live()
                            ->visible(fn (Forms\Get $get) => \App\Models\Pasien::find($get('pasien_id'))?->kategori_otomatis !== 'Balita'),
                    ]),
                    
                Forms\Components\Section::make('Khusus Ibu Hamil (Opsional)')
                    ->schema([
                        Forms\Components\TextInput::make('tensi_darah')
                            ->label('Tekanan Darah (mmHg)')
                            ->placeholder('Contoh: 120/80')
                            ->maxLength(255),
                            
                        Forms\Components\TextInput::make('lingkar_lengan')
                            ->label('Lingkar Lengan Atas (LiLA) (cm)')
                            ->numeric()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Forms\Get $get, Forms\Set $set) => static::calculateBumil($get, $set)),
                            
                        Forms\Components\TextInput::make('tablet_tambah_darah')
                            ->label('Tablet Tambah Darah (Total Butir)')
                            ->numeric()
                            ->placeholder('Misal: 30'),
                            
                        Forms\Components\Select::make('imunisasi_tetanus')
                            ->label('Imunisasi Tetanus')
                            ->options([
                                'Belum' => 'Belum',
                                'TT1' => 'TT1',
                                'TT2' => 'TT2',
                                'TT3' => 'TT3',
                                'TT4' => 'TT4',
                                'TT5' => 'TT5',
                            ]),
                            
                        Forms\Components\Select::make('hasil_lab')
                            ->label('Pemeriksaan Laboratorium')
                            ->options([
                                'Normal' => 'Normal',
                                'Ada Indikasi Bahaya' => 'Ada Indikasi Bahaya',
                            ]),
                            
                        Forms\Components\Select::make('hasil_usg')
                            ->label('Pemeriksaan USG')
                            ->options([
                                'Belum' => 'Belum',
                                'Trimester 1' => 'USG Trimester 1',
                                'Trimester 2' => 'USG Trimester 2',
                                'Trimester 3' => 'USG Trimester 3',
                            ]),
                            
                        Forms\Components\Select::make('risiko_kehamilan')
                            ->label('Status Risiko Kehamilan (Otomatis)')
                            ->options([
                                'Normal' => 'Normal (Risiko Rendah)',
                                'Risiko Tinggi' => 'Risiko Tinggi (KEK / Tensi)',
                                'Sangat Tinggi' => 'Risiko Sangat Tinggi',
                            ])
                            ->default('Normal'),
                    ])
                    ->columns(2)
                    ->visible(fn (Forms\Get $get) => $get('sedang_hamil') === 'Ya'),

                Forms\Components\Section::make('Khusus Lansia (Opsional)')
                    ->schema([
                        Forms\Components\Select::make('status_ptm_lansia')
                            ->label('Status Penyakit Tidak Menular (PTM)')
                            ->options([
                                'Terkontrol' => 'Sehat / PTM Terkontrol',
                                'Tidak Stabil' => 'Risiko Ringan-Sedang (PTM Tidak Stabil)',
                                'Komplikasi' => 'Risiko Tinggi (Komplikasi / Riwayat Jatuh)',
                            ]),

                        Forms\Components\Select::make('kemandirian_lansia')
                            ->label('Kemandirian Lansia')
                            ->options([
                                'Mandiri' => 'Mandiri',
                                'Bergantung' => 'Ketergantungan pada Orang Lain (Bedridden)',
                            ]),
                    ])
                    ->columns(2)
                    ->visible(fn (Forms\Get $get) => \App\Models\Pasien::find($get('pasien_id'))?->kategori_otomatis === 'Lansia'),
                    
                Forms\Components\Section::make('Diagnosa & Tindakan Tambahan')
                    ->schema([
                        Forms\Components\Select::make('penyakits')
                            ->label('Penyakit Terdeteksi (Opsional)')
                            ->relationship('penyakits', 'nama')
                            ->multiple()
                            ->preload()
                            ->searchable()
                            ->columnSpanFull(),
                            
                        Forms\Components\Select::make('imunisasis')
                            ->label('Imunisasi yang Diberikan (Khusus Balita)')
                            ->relationship('imunisasis', 'nama')
                            ->multiple()
                            ->preload()
                            ->searchable()
                            ->visible(fn (Forms\Get $get) => \App\Models\Pasien::find($get('pasien_id'))?->kategori_otomatis === 'Balita')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('pasien.nama')
                    ->label('Pasien')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('pasien.posyandu.nama')
                    ->label('Posyandu Asal')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('tanggal_pemeriksaan')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('berat_badan')
                    ->label('BB (kg)'),

                Tables\Columns\TextColumn::make('tinggi_badan')
                    ->label('TB (cm)'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('kategori_pasien')
                    ->label('Kategori Pasien')
                    ->options([
                        'Balita' => 'Balita',
                        'Ibu Hamil' => 'Ibu Hamil',
                        'Lansia' => 'Lansia',
                    ])
                    ->query(function (\Illuminate\Database\Eloquent\Builder $query, array $data): \Illuminate\Database\Eloquent\Builder {
                        if (! empty($data['value'])) {
                            return match ($data['value']) {
                                'Balita', 'Lansia' => $query->whereHas('pasien', function ($q) use ($data) {
                                    $now = \Carbon\Carbon::now();
                                    if ($data['value'] === 'Balita') {
                                        $q->where('tanggal_lahir', '>=', $now->copy()->subYears(5));
                                    } else {
                                        $q->where('tanggal_lahir', '<=', $now->copy()->subYears(60));
                                    }
                                }),
                                'Ibu Hamil' => $query->where('sedang_hamil', 'Ya'),
                                default => $query
                            };
                        }
                        return $query;
                    }),
                Tables\Filters\SelectFilter::make('puskesmas_id')
                    ->label('Filter Puskesmas')
                    ->relationship('pasien.posyandu.puskesmas', 'nama_puskesmas')
                    ->searchable()
                    ->preload()
                    ->visible(fn () => auth()->user()?->role === 'super_admin'),
                Tables\Filters\SelectFilter::make('desa_id')
                    ->label('Filter Desa')
                    ->relationship('pasien.posyandu.desa', 'nama', function ($query) {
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
                Tables\Filters\SelectFilter::make('posyandu_id')
                    ->label('Filter Posyandu')
                    ->relationship('pasien.posyandu', 'nama', function ($query) {
                        $user = auth()->user();
                        if ($user?->role === 'kader' && $user?->posyandu_id) {
                            $query->where('id', $user->posyandu_id);
                        } elseif ($user?->role !== 'super_admin' && $user?->puskesmas_id) {
                            $query->where('puskesmas_id', $user->puskesmas_id);
                        }
                    })
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                // Tombol Edit (Hanya Ikon Pensil + Tooltip)
                Tables\Actions\EditAction::make()->iconButton()->tooltip("Edit")
                    ->iconButton()
                    ->tooltip('Edit Pemeriksaan'),
            ])
            ->headerActions([
                \pxlrbt\FilamentExcel\Actions\Tables\ExportAction::make()
                    ->iconButton()
                    ->icon('heroicon-m-arrow-down-tray')
                    ->tooltip('Unduh Excel'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    \pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction::make(),
                ]),
            ]);
    }
    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        // Jika Super Admin (Dinas), tampilkan SEMUA data
        if ($user->role === 'super_admin') {
            return $query;
        }

        // Jika Admin Puskesmas, tampilkan data yang terkait puskesmasnya saja
        if ($user->role === 'admin_puskesmas') {
            return $query->whereHas('user', function ($q) use ($user) {
                $q->where('puskesmas_id', $user->puskesmas_id);
            });
        }

        // Jika Kader, tampilkan data semua pasien yang terdaftar di Posyandu miliknya
        if ($user->role === 'kader') {
            return $query->whereHas('pasien', function ($q) use ($user) {
                $q->where('posyandu_id', $user->posyandu_id);
            });
        }

        return $query;
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()?->role === 'super_admin';
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->role === 'super_admin';
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPemeriksaans::route('/'),
            'create' => Pages\CreatePemeriksaan::route('/create'),
            'edit' => Pages\EditPemeriksaan::route('/{record}/edit'),
        ];
    }

    public static function calculateGizi(Forms\Get $get, Forms\Set $set): void
    {
        $pasienId = $get('pasien_id');
        $bb = (float) $get('berat_badan');
        $tb = (float) $get('tinggi_badan');
        
        if (!$pasienId || $bb <= 0 || $tb <= 0) return;

        $pasien = \App\Models\Pasien::find($pasienId);
        if (!$pasien) return;

        $tb_m = $tb / 100;
        $imt = $bb / ($tb_m * $tb_m);

        if (strtolower($pasien->kategori_otomatis ?? '') === 'balita') {
            // Simplified logic for demo purposes
            if ($imt < 13.5) {
                $set('status_gizi', 'Gizi Buruk');
            } elseif ($imt >= 13.5 && $imt < 14.5) {
                $set('status_gizi', 'Gizi Kurang');
            } elseif ($imt >= 18) {
                $set('status_gizi', 'Overweight');
            } else {
                $set('status_gizi', 'Normal');
            }

            // Simplified Stunting heuristic
            $umurBulan = \Carbon\Carbon::parse($pasien->tanggal_lahir)->diffInMonths(now());
            $tbNormal = 50 + ($umurBulan * 0.6); // Rough average
            
            if ($tb < ($tbNormal * 0.9)) { // Below 90% of expected height
                $set('indikasi_stunting', 'Ya');
            } else {
                $set('indikasi_stunting', 'Tidak');
            }
        }
    }

    public static function calculateBumil(Forms\Get $get, Forms\Set $set): void
    {
        $lila = (float) $get('lingkar_lengan');
        if ($lila > 0 && $lila < 23.5) {
            $set('risiko_kehamilan', 'Risiko Tinggi');
        } elseif ($lila >= 23.5) {
            $set('risiko_kehamilan', 'Normal');
        }
    }
}