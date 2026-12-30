<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PasienResource\Pages;
use App\Models\Pasien;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder; // <--- SUDAH DIPINDAHKAN KE SINI (DILUAR CLASS)

class PasienResource extends Resource
{
    protected static ?string $model = Pasien::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Pasien';
    protected static ?string $pluralModelLabel = 'Pasien';
    protected static ?string $navigationGroup = 'Posyandu';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama')
                    ->label('Nama Lengkap')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('nik')
                    ->label('NIK')
                    ->numeric()
                    ->length(16),

                // Kategori dihapus dari form, dihitung otomatis dari tanggal_lahir

                Forms\Components\Select::make('posyandu_id')
                    ->label('Posyandu')
                    ->relationship('posyandu', 'nama', function ($query) {
                        $user = auth()->user();
                        if ($user?->role === 'kader' && $user?->posyandu_id) {
                            $query->where('id', $user->posyandu_id);
                        } elseif ($user?->role !== 'super_admin' && $user?->puskesmas_id) {
                            $query->where('puskesmas_id', $user->puskesmas_id);
                        }
                    })
                    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nama} - Desa " . ($record->desa->nama ?? 'Unknown'))
                    ->default(fn () => auth()->user()?->role === 'kader' ? auth()->user()?->posyandu_id : null)
                    ->searchable()
                    ->preload(),

                Forms\Components\Grid::make(2)
                    ->schema([
                        Forms\Components\TextInput::make('tempat_lahir')
                            ->label('Tempat Lahir')
                            ->maxLength(255),
                            
                        Forms\Components\DatePicker::make('tanggal_lahir')
                            ->label('Tanggal Lahir')
                            ->live()
                            ->required(),
                    ]),
                    
                Forms\Components\TextInput::make('bb_lahir')
                    ->label('Berat Badan Lahir (kg)')
                    ->numeric()
                    ->visible(fn (Forms\Get $get) => $get('tanggal_lahir') && \Carbon\Carbon::parse($get('tanggal_lahir'))->age < 5),

                Forms\Components\TextInput::make('tb_lahir')
                    ->label('Tinggi Badan Lahir (cm)')
                    ->numeric()
                    ->visible(fn (Forms\Get $get) => $get('tanggal_lahir') && \Carbon\Carbon::parse($get('tanggal_lahir'))->age < 5),
                    
                Forms\Components\TextInput::make('nama_ayah')
                    ->label('Nama Ayah')
                    ->maxLength(255)
                    ->visible(fn (Forms\Get $get) => $get('tanggal_lahir') && \Carbon\Carbon::parse($get('tanggal_lahir'))->age < 5),
                    
                Forms\Components\TextInput::make('nama_ibu')
                    ->label('Nama Ibu')
                    ->maxLength(255)
                    ->visible(fn (Forms\Get $get) => $get('tanggal_lahir') && \Carbon\Carbon::parse($get('tanggal_lahir'))->age < 5),
                    
                Forms\Components\TextInput::make('no_telp')
                    ->label('Nomor Telepon')
                    ->tel()
                    ->maxLength(20)
                    ->visible(fn (Forms\Get $get) => $get('tanggal_lahir') && \Carbon\Carbon::parse($get('tanggal_lahir'))->age < 5),

                Forms\Components\Textarea::make('alamat')
                    ->label('Alamat')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('kategori_otomatis')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn (string $state): string => match (strtolower($state)) {
                        'balita' => 'info',
                        'ibu hamil', 'ibu_hamil' => 'warning',
                        'lansia' => 'success',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('posyandu.nama')
                    ->label('Posyandu')
                    ->searchable(),

                Tables\Columns\TextColumn::make('tanggal_lahir')
                    ->label('Tanggal Lahir')
                    ->date('d M Y'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('kategori_otomatis')
                    ->label('Kategori')
                    ->options([
                        'Balita' => 'Balita',
                        'Ibu Hamil' => 'Ibu Hamil',
                        'Lansia' => 'Lansia',
                        'Dewasa' => 'Anak/Dewasa',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        if (empty($data['value'])) {
                            return $query;
                        }
                        
                        $now = \Carbon\Carbon::now();
                        
                        return match ($data['value']) {
                            'Balita' => $query->where('tanggal_lahir', '>=', $now->copy()->subYears(5)),
                            'Lansia' => $query->where('tanggal_lahir', '<=', $now->copy()->subYears(60)),
                            'Ibu Hamil' => $query->whereHas('pemeriksaans', function($q) {
                                $q->where('sedang_hamil', 'Ya');
                            }),
                            'Dewasa' => $query->where('tanggal_lahir', '<', $now->copy()->subYears(5))
                                              ->where('tanggal_lahir', '>', $now->copy()->subYears(60))
                                              ->whereDoesntHave('pemeriksaans', function($q) {
                                                  $q->where('sedang_hamil', 'Ya');
                                              }),
                            default => $query,
                        };
                    }),
                Tables\Filters\SelectFilter::make('puskesmas_id')
                    ->label('Filter Puskesmas')
                    ->relationship('posyandu.puskesmas', 'nama_puskesmas')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('desa_id')
                    ->label('Filter Desa')
                    ->relationship('desa', 'nama')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('posyandu_id')
                    ->label('Filter Posyandu')
                    ->relationship('posyandu', 'nama')
                    ->searchable()
                    ->preload()
                    ->visible(fn () => auth()->user()?->role === 'super_admin'),
            ])
            ->actions([
                // Tombol Lihat
                Tables\Actions\ViewAction::make()->iconButton()->tooltip('Lihat'),

                // Tombol Edit (Hanya Ikon Pensil + Tooltip)
                Tables\Actions\EditAction::make()->iconButton()->tooltip('Edit'),

                // Tombol Cetak QR
                Tables\Actions\Action::make('cetak_qr')
                    ->iconButton()
                    ->tooltip('Cetak QR')
                    ->icon('heroicon-o-qr-code')
                    ->color('info')
                    ->visible(fn () => auth()->user()?->role !== 'super_admin')
                    ->action(function ($record) {
                        if (empty($record->qr_uuid)) {
                            $record->qr_uuid = \Illuminate\Support\Str::uuid()->toString();
                            $record->save();
                        }
                        
                        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.qr-single', ['pasien' => $record]);
                        return response()->streamDownload(fn () => print($pdf->output()), "qr-{$record->nik}.pdf");
                    }),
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
                    Tables\Actions\BulkAction::make('cetak_qr_massal')
                        ->label('🖨️ Cetak Stiker QR Massal')
                        ->icon('heroicon-o-printer')
                        ->color('success')
                        ->visible(fn () => auth()->user()?->role !== 'super_admin')
                        ->action(function (\Illuminate\Database\Eloquent\Collection $records) {
                            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.qr-massal', ['pasiens' => $records]);
                            return response()->streamDownload(fn () => print($pdf->output()), "qr-massal.pdf");
                        })
                        ->deselectRecordsAfterCompletion(),
                ]),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()->latest();
        $user = auth()->user();

        if ($user?->role === 'kader' && $user?->posyandu_id) {
            $query->where('posyandu_id', $user->posyandu_id);
        } elseif ($user?->role !== 'super_admin' && $user?->puskesmas_id) {
            $query->whereHas('posyandu', fn ($q) => $q->where('puskesmas_id', $user->puskesmas_id));
        }

        return $query;
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        // Hanya super_admin (Admin Dinas) yang boleh hapus data rekam medis
        return auth()->user()?->role === 'super_admin';
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->role === 'super_admin';
    }

    public static function infolist(\Filament\Infolists\Infolist $infolist): \Filament\Infolists\Infolist
    {
        return $infolist
            ->schema([
                \Filament\Infolists\Components\Grid::make(1)
                    ->schema([
                        \Filament\Infolists\Components\Section::make('Biodata Pasien')
                            ->schema([
                                \Filament\Infolists\Components\TextEntry::make('nama')
                                    ->label('Nama Lengkap')
                                    ->size('lg')
                                    ->weight('bold'),
                                \Filament\Infolists\Components\TextEntry::make('nik')
                                    ->label('NIK'),
                                \Filament\Infolists\Components\TextEntry::make('tanggal_lahir')
                                    ->label('TTL')
                                    ->getStateUsing(fn ($record) => 
                                        ($record->tempat_lahir ? $record->tempat_lahir . ', ' : '') . 
                                        ($record->tanggal_lahir ? \Carbon\Carbon::parse($record->tanggal_lahir)->format('d F Y') : '-')
                                    ),
                                \Filament\Infolists\Components\TextEntry::make('kategori_otomatis')
                                    ->label('Kategori')
                                    ->badge()
                                    ->color(fn (string $state): string => match (strtolower($state)) {
                                        'balita' => 'info',
                                        'ibu hamil', 'ibu_hamil' => 'warning',
                                        'lansia' => 'success',
                                        default => 'gray',
                                    }),
                                \Filament\Infolists\Components\TextEntry::make('posyandu.nama')
                                    ->label('Posyandu Asal'),
                            ])
                            ->columns(2),

                        \Filament\Infolists\Components\Section::make('QR Code (Identitas Digital)')
                            ->schema([
                                \Filament\Infolists\Components\TextEntry::make('qr_uuid')
                                    ->label('Scan QR Code')
                                    ->html()
                                    ->getStateUsing(function ($record) {
                                        if (!$record->qr_uuid) return '<span class="text-red-500 font-bold">QR Code Belum Tersedia</span>';
                                        $qr = base64_encode(\SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')->size(240)->margin(2)->errorCorrection('M')->generate($record->qr_uuid));
                                        return "<div class='flex flex-col items-center justify-center p-4 bg-white border-2 border-dashed border-gray-300 rounded-lg w-48'><img src='data:image/png;base64,{$qr}' alt='QR Code' class='mb-2 w-36 h-36 bg-white'/><span class='text-xs text-gray-500 font-mono text-center break-all'>{$record->qr_uuid}</span></div>";
                                    }),
                            ])
                            ->collapsible()
                            ->collapsed(false),
                            
                        \Filament\Infolists\Components\Section::make('Data Lahir')
                            ->schema([
                                \Filament\Infolists\Components\TextEntry::make('bb_lahir')
                                    ->label('Berat Badan Lahir')
                                    ->suffix(' kg'),
                                \Filament\Infolists\Components\TextEntry::make('tb_lahir')
                                    ->label('Tinggi Badan Lahir')
                                    ->suffix(' cm'),
                            ])
                            ->columns(2)
                            ->visible(fn ($record) => strtolower($record->kategori_otomatis) === 'balita'),

                        \Filament\Infolists\Components\Section::make('Data Orang Tua')
                            ->schema([
                                \Filament\Infolists\Components\TextEntry::make('nama_ayah')
                                    ->label('Nama Ayah'),
                                \Filament\Infolists\Components\TextEntry::make('nama_ibu')
                                    ->label('Nama Ibu'),
                                \Filament\Infolists\Components\TextEntry::make('no_telp')
                                    ->label('No. Telepon'),
                                \Filament\Infolists\Components\TextEntry::make('alamat')
                                    ->label('Alamat')
                                    ->columnSpanFull(),
                            ])
                            ->columns(3)
                            ->visible(fn ($record) => strtolower($record->kategori_otomatis) === 'balita'),

                        \Filament\Infolists\Components\Tabs::make('Riwayat')
                            ->tabs([
                                \Filament\Infolists\Components\Tabs\Tab::make('Pertumbuhan')
                                    ->schema([
                                        \Filament\Infolists\Components\Livewire::make(PasienResource\Widgets\PasienGrowthChart::class),
                                    ]),
                                \Filament\Infolists\Components\Tabs\Tab::make('Imunisasi')
                                    ->schema([
                                        \Filament\Infolists\Components\Livewire::make(PasienResource\Widgets\PasienImunisasiTableWidget::class),
                                    ]),
                                \Filament\Infolists\Components\Tabs\Tab::make('PMT & Vitamin')
                                    ->schema([
                                        \Filament\Infolists\Components\RepeatableEntry::make('pemeriksaans')
                                            ->label('Riwayat Pemberian PMT & Vitamin')
                                            ->schema([
                                                \Filament\Infolists\Components\TextEntry::make('tanggal_pemeriksaan')
                                                    ->label('Tanggal')
                                                    ->date('d M Y')
                                                    ->icon('heroicon-m-calendar'),
                                                    
                                                \Filament\Infolists\Components\TextEntry::make('vitamin.nama')
                                                    ->label('Jenis Vitamin')
                                                    ->badge()
                                                    ->color('info')
                                                    ->listWithLineBreaks()
                                                    ->placeholder('-'),
                                                    
                                                \Filament\Infolists\Components\TextEntry::make('keterangan_pmt')
                                                    ->label('Keterangan PMT')
                                                    ->badge()
                                                    ->color(fn ($state) => match ($state) {
                                                        'Diberikan' => 'success',
                                                        'Tidak Diberikan' => 'danger',
                                                        default => 'gray',
                                                    })
                                                    ->placeholder('-'),
                                            ])
                                            ->columns(3)
                                    ]),
                            ])
                            ->visible(fn ($record) => strtolower($record->kategori_otomatis) === 'balita'),
                            
                        \Filament\Infolists\Components\Section::make('Riwayat Kehamilan')
                            ->schema([
                                \Filament\Infolists\Components\Livewire::make(PasienResource\Widgets\PasienIbuHamilTableWidget::class),
                            ])
                            ->visible(fn ($record) => strtolower($record->kategori_otomatis) !== 'balita' && $record->pemeriksaans()->where('sedang_hamil', 'Ya')->exists()),
                    ])
                    ->columnSpan('full')
                    ->extraAttributes(['class' => 'max-w-4xl mx-auto']), // Center the grid
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPasiens::route('/'),
            'create' => Pages\CreatePasien::route('/create'),
            'view' => Pages\ViewPasien::route('/{record}'),
            'edit' => Pages\EditPasien::route('/{record}/edit'),
        ];
    }
}