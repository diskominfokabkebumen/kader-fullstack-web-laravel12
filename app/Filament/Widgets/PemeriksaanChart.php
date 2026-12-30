<?php

namespace App\Filament\Widgets;

use App\Models\Pemeriksaan;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class PemeriksaanChart extends ChartWidget
{
    protected static ?int $sort = 3;
    
    protected static ?string $heading = 'Tren Pemeriksaan Pasien (Tahun Ini)';

    protected int | string | array $columnSpan = 1;

    protected function getData(): array
    {
        $data = [];
        $months = [];

        // Ambil data 6 bulan terakhir sampai bulan ini
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = $date->translatedFormat('M Y');

            $query = Pemeriksaan::whereMonth('tanggal_pemeriksaan', $date->month)
                ->whereYear('tanggal_pemeriksaan', $date->year);

            $user = auth()->user();
            if ($user?->role === 'kader' && $user?->posyandu_id) {
                $query->whereHas('pasien', fn($q) => $q->where('posyandu_id', $user->posyandu_id));
            } elseif ($user?->role !== 'super_admin' && $user?->puskesmas_id) {
                $query->whereHas('pasien.posyandu', fn($q) => $q->where('puskesmas_id', $user->puskesmas_id));
            }

            $count = $query->count();

            $data[] = $count;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Pemeriksaan',
                    'data' => $data,
                    'borderColor' => '#FF8FAB',
                    'backgroundColor' => 'rgba(255, 143, 171, 0.1)',
                    'fill' => true,
                    'tension' => 0.4,
                ],
            ],
            'labels' => $months,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}