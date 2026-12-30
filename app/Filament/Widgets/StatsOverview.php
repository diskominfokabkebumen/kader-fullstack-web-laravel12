<?php

namespace App\Filament\Widgets;

use App\Models\Pasien;
use App\Models\Posyandu;
use App\Models\Pemeriksaan;
use Filament\Widgets\Widget;

class StatsOverview extends Widget
{
    protected static string $view = 'filament.widgets.stats-overview';

    protected int | string | array $columnSpan = 'full';

    protected function getViewData(): array
    {
        $user = auth()->user();

        $pasienQuery = Pasien::query();
        $posyanduQuery = Posyandu::query();
        $pemeriksaanQuery = Pemeriksaan::whereMonth('tanggal_pemeriksaan', now()->month)
            ->whereYear('tanggal_pemeriksaan', now()->year);

        if ($user?->role === 'kader' && $user?->posyandu_id) {
            $pasienQuery->where('posyandu_id', $user->posyandu_id);
            $posyanduQuery->where('id', $user->posyandu_id);
            $pemeriksaanQuery->whereHas('pasien', fn ($q) => $q->where('posyandu_id', $user->posyandu_id));
        } elseif ($user?->role !== 'super_admin' && $user?->puskesmas_id) {
            $pasienQuery->whereHas('posyandu', fn ($q) => $q->where('puskesmas_id', $user->puskesmas_id));
            $posyanduQuery->where('puskesmas_id', $user->puskesmas_id);
            $pemeriksaanQuery->whereHas('pasien.posyandu', fn ($q) => $q->where('puskesmas_id', $user->puskesmas_id));
        }

        // 1. 3 Sasaran Siklus Hidup
        $totalBalita = (clone $pasienQuery)
            ->where('tanggal_lahir', '>=', now()->subYears(5))
            ->count();

        $totalIbuHamil = (clone $pasienQuery)
            ->where(function ($q) {
                $q->whereIn('kategori', ['Ibu Hamil', 'ibu_hamil'])
                  ->orWhereHas('pemeriksaans', fn ($pq) => $pq->where('sedang_hamil', 'Ya'));
            })
            ->count();

        $totalLansia = (clone $pasienQuery)
            ->where('tanggal_lahir', '<=', now()->subYears(60))
            ->count();

        // 2. Indikator Risiko Bulan Ini
        $stuntingBulanIni = (clone $pemeriksaanQuery)
            ->where('indikasi_stunting', 'Ya')
            ->count();

        $bumilRistiBulanIni = (clone $pemeriksaanQuery)
            ->whereIn('risiko_kehamilan', ['Risiko Tinggi', 'Sangat Tinggi'])
            ->count();

        $lansiaRistiBulanIni = (clone $pemeriksaanQuery)
            ->where(function ($q) {
                $q->whereIn('status_ptm_lansia', ['Komplikasi', 'Tidak Stabil'])
                  ->orWhere('kemandirian_lansia', 'Bergantung');
            })
            ->count();

        // 3. Cakupan Posyandu & QR KIA
        $totalPosyandu = $posyanduQuery->count();
        $pemeriksaanBulanIni = (clone $pemeriksaanQuery)->count();

        $totalPasien = (clone $pasienQuery)->count();
        $totalDigital = (clone $pasienQuery)->whereNotNull('qr_uuid')->count();
        $persenDigital = $totalPasien > 0 ? round(($totalDigital / $totalPasien) * 100, 1) : 0;

        return compact(
            'totalBalita',
            'totalIbuHamil',
            'totalLansia',
            'stuntingBulanIni',
            'bumilRistiBulanIni',
            'lansiaRistiBulanIni',
            'totalPosyandu',
            'pemeriksaanBulanIni',
            'totalPasien',
            'totalDigital',
            'persenDigital'
        );
    }
}
