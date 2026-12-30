<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class PenyakitChart extends ChartWidget
{
    protected static ?string $heading = 'Statistik Kategori Penyakit Terdeteksi';
    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $user = auth()->user();
        
        $query = DB::table('pemeriksaan_penyakit')
            ->join('master_penyakit', 'pemeriksaan_penyakit.penyakit_id', '=', 'master_penyakit.id')
            ->join('pemeriksaans', 'pemeriksaan_penyakit.pemeriksaan_id', '=', 'pemeriksaans.id')
            ->join('pasiens', 'pemeriksaans.pasien_id', '=', 'pasiens.id')
            ->select('master_penyakit.nama as nama_penyakit', DB::raw('count(*) as total'));

        if ($user?->role === 'kader' && $user?->posyandu_id) {
            $query->where('pasiens.posyandu_id', $user->posyandu_id);
        } elseif ($user?->role !== 'super_admin' && $user?->puskesmas_id) {
            $query->join('posyandus', 'pasiens.posyandu_id', '=', 'posyandus.id')
                  ->where('posyandus.puskesmas_id', $user->puskesmas_id);
        }

        $penyakitStats = $query->groupBy('master_penyakit.nama')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Total Kasus',
                    'data' => $penyakitStats->pluck('total')->toArray(),
                    'backgroundColor' => [
                        '#FF8FAB', // Pink Blush
                        '#FFB5A7', // Chart Peach
                        '#A2D2FF', // Chart Blue
                        '#8DE4AF', // Chart Mint
                        '#C9A9E9', // Soft Lavender
                    ],
                ],
            ],
            'labels' => $penyakitStats->pluck('nama_penyakit')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
