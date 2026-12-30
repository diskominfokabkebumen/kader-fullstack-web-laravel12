<?php

namespace App\Filament\Widgets;

use App\Models\Posyandu;
use Filament\Widgets\Widget;

use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use App\Models\Puskesmas;
use App\Models\Desa;

class PosyanduMapWidget extends Widget implements HasForms
{
    use InteractsWithForms;

    protected static string $view = 'filament.widgets.posyandu-map-widget';
    protected int | string | array $columnSpan = 'full';
    
    // Sort order
    protected static ?int $sort = 2;

    public static function canView(): bool
    {
        // Kader does not need to see the map since they only manage one Posyandu
        return auth()->user()?->role !== 'kader';
    }

    public ?int $filter_puskesmas_id = null;
    public ?int $filter_desa_id = null;
    public string $filter_kategori = 'semua';

    public array $mapData = [];
    public float $mapCenterLat = -7.6775;
    public float $mapCenterLng = 109.6511;
    public int $mapZoom = 10;

    public function mount(): void
    {
        $this->updateMapData();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('filter_kategori')
                    ->label('Tampilkan Data')
                    ->options([
                        'semua' => 'Semua Kategori',
                        'balita' => 'Hanya Balita',
                        'bumil' => 'Hanya Ibu Hamil',
                        'lansia' => 'Hanya Lansia',
                    ])
                    ->default('semua')
                    ->live()
                    ->afterStateUpdated(fn() => $this->updateMapData()),

                Select::make('filter_puskesmas_id')
                    ->label('Pilih Puskesmas (Filter)')
                    ->options(Puskesmas::pluck('nama_puskesmas', 'id'))
                    ->live()
                    ->searchable()
                    ->placeholder('Semua Puskesmas')
                    ->visible(fn() => auth()->user()?->role === 'super_admin')
                    ->afterStateUpdated(fn() => $this->updateMapData()),

                Select::make('filter_desa_id')
                    ->label('Pilih Desa / Kelurahan (Filter)')
                    ->options(function () {
                        $user = auth()->user();
                        if ($user && $user->puskesmas_id) {
                            $puskesmas = Puskesmas::find($user->puskesmas_id);
                            if ($puskesmas) {
                                return Desa::where('kecamatan_id', $puskesmas->kecamatan_id)->pluck('nama', 'id');
                            }
                        }
                        return [];
                    })
                    ->live()
                    ->searchable()
                    ->placeholder('Semua Desa')
                    ->visible(fn() => auth()->user()?->role === 'admin_puskesmas')
                    ->afterStateUpdated(fn() => $this->updateMapData()),
            ])->columns(3);
    }

    public ?array $puskesmasMarker = null;

    public function updateMapData(): void
    {
        $user = auth()->user();

        $posyanduQuery = Posyandu::whereNotNull('latitude')->whereNotNull('longitude');
        $this->puskesmasMarker = null;
        
        if ($user?->role === 'super_admin') {
            if ($this->filter_puskesmas_id) {
                $posyanduQuery->where('puskesmas_id', $this->filter_puskesmas_id);
                $pusk = Puskesmas::find($this->filter_puskesmas_id);
                if ($pusk && $pusk->latitude && $pusk->longitude) {
                    $this->mapCenterLat = (float) $pusk->latitude;
                    $this->mapCenterLng = (float) $pusk->longitude;
                    $this->mapZoom = 13;
                    $this->puskesmasMarker = [
                        'lat' => $pusk->latitude,
                        'lng' => $pusk->longitude,
                        'nama' => $pusk->nama_puskesmas,
                    ];
                }
            } else {
                // Default se-Kabupaten
                $this->mapCenterLat = -7.6775;
                $this->mapCenterLng = 109.6511;
                $this->mapZoom = 10;
            }
        } elseif ($user?->role === 'admin_puskesmas') {
            if ($user->puskesmas_id) {
                $posyanduQuery->where('puskesmas_id', $user->puskesmas_id);
                $pusk = Puskesmas::find($user->puskesmas_id);
                if ($pusk && $pusk->latitude && $pusk->longitude) {
                    $this->mapCenterLat = (float) $pusk->latitude;
                    $this->mapCenterLng = (float) $pusk->longitude;
                    $this->mapZoom = 13;
                    $this->puskesmasMarker = [
                        'lat' => $pusk->latitude,
                        'lng' => $pusk->longitude,
                        'nama' => $pusk->nama_puskesmas,
                    ];
                }
            }
            if ($this->filter_desa_id) {
                $posyanduQuery->where('desa_id', $this->filter_desa_id);
                $desa = Desa::find($this->filter_desa_id);
                if ($desa && $desa->latitude && $desa->longitude) {
                    $this->mapCenterLat = (float) $desa->latitude;
                    $this->mapCenterLng = (float) $desa->longitude;
                    $this->mapZoom = 14;
                }
            }
        }
        
        $posyandus = $posyanduQuery->with(['pemeriksaans' => function($q) {
            // Ambil pemeriksaan terbaru per pasien untuk menghitung risiko akurat
            $q->latest('tanggal_pemeriksaan');
        }, 'pemeriksaans.pasien'])->get();

        $data = [];
        
        foreach ($posyandus as $p) {
            // Filter only the most recent pemeriksaan per pasien
            $latestPemeriksaans = $p->pemeriksaans->unique('pasien_id');

            $balita_bahaya = 0; $balita_waspada = 0;
            $bumil_bahaya = 0; $bumil_waspada = 0;
            $lansia_bahaya = 0; $lansia_waspada = 0;

            foreach ($latestPemeriksaans as $pem) {
                $kategori = $pem->pasien->kategori_otomatis ?? 'Balita';
                $risiko = $pem->tingkat_risiko;

                if ($kategori === 'Balita') {
                    if ($risiko === 'Bahaya') $balita_bahaya++;
                    elseif ($risiko === 'Waspada') $balita_waspada++;
                } elseif ($pem->sedang_hamil === 'Ya') {
                    if ($risiko === 'Bahaya') $bumil_bahaya++;
                    elseif ($risiko === 'Waspada') $bumil_waspada++;
                } elseif ($kategori === 'Lansia') {
                    if ($risiko === 'Bahaya') $lansia_bahaya++;
                    elseif ($risiko === 'Waspada') $lansia_waspada++;
                }
            }

            $data[] = [
                'id' => $p->id,
                'nama' => $p->nama,
                'lat' => $p->latitude,
                'lng' => $p->longitude,
                'balita_bahaya' => $balita_bahaya,
                'balita_waspada' => $balita_waspada,
                'bumil_bahaya' => $bumil_bahaya,
                'bumil_waspada' => $bumil_waspada,
                'lansia_bahaya' => $lansia_bahaya,
                'lansia_waspada' => $lansia_waspada,
            ];
        }

        $this->mapData = $data;
    }
}
