<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class ImunisasiChart extends ChartWidget
{
    protected static ?string $heading = 'Cakupan Vaksinasi Balita';
    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $user = auth()->user();

        $query = DB::table('pemeriksaan_imunisasi')
            ->join('master_imunisasi', 'pemeriksaan_imunisasi.imunisasi_id', '=', 'master_imunisasi.id')
            ->join('pemeriksaans', 'pemeriksaan_imunisasi.pemeriksaan_id', '=', 'pemeriksaans.id')
            ->join('pasiens', 'pemeriksaans.pasien_id', '=', 'pasiens.id')
            ->select('master_imunisasi.nama as nama_vaksin', DB::raw('count(*) as total'));

        if ($user?->role === 'kader' && $user?->posyandu_id) {
            $query->where('pasiens.posyandu_id', $user->posyandu_id);
        } elseif ($user?->role !== 'super_admin' && $user?->puskesmas_id) {
            $query->join('posyandus', 'pasiens.posyandu_id', '=', 'posyandus.id')
                  ->where('posyandus.puskesmas_id', $user->puskesmas_id);
        }

        $imunisasiStats = $query->groupBy('master_imunisasi.nama')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Total Diberikan',
                    'data' => $imunisasiStats->pluck('total')->toArray(),
                    'backgroundColor' => [
                        '#FF8FAB', // Pink Blush
                        '#FFB5A7', // Chart Peach
                        '#A2D2FF', // Chart Blue
                        '#8DE4AF', // Chart Mint
                        '#C9A9E9', // Soft Lavender
                    ],
                ],
            ],
            'labels' => $imunisasiStats->pluck('nama_vaksin')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
