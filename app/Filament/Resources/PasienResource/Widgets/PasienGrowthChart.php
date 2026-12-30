<?php

namespace App\Filament\Resources\PasienResource\Widgets;

use App\Models\Pemeriksaan;
use Filament\Widgets\ChartWidget;
use Illuminate\Database\Eloquent\Model;

class PasienGrowthChart extends ChartWidget
{
    protected static ?string $heading = 'Grafik Pertumbuhan Pasien';
    protected static ?string $maxHeight = '300px';
    protected int | string | array $columnSpan = 'full';

    public ?Model $record = null;

    protected function getData(): array
    {
        if (!$this->record) {
            return ['datasets' => [], 'labels' => []];
        }

        $pemeriksaans = Pemeriksaan::where('pasien_id', $this->record->id)
            ->orderBy('tanggal_pemeriksaan')
            ->get();

        // Siapkan array data berat badan (sumbu Y) berdasarkan indeks umur bulan (sumbu X)
        $dataBeratBadan = array_fill(0, 61, null);

        foreach ($pemeriksaans as $pem) {
            $umurBulan = \Carbon\Carbon::parse($this->record->tanggal_lahir)
                ->diffInMonths($pem->tanggal_pemeriksaan);
            
            if ($umurBulan >= 0 && $umurBulan <= 60) {
                // Jika ada lebih dari 1 pemeriksaan di bulan yang sama, ambil yang terakhir
                $dataBeratBadan[$umurBulan] = $pem->berat_badan;
            }
        }

        // --- Data Standar Aproksimasi KMS WHO (Garis Hijau Median) ---
        // Nilai disederhanakan untuk keperluan visualisasi dashboard
        $whoMedianBoys = [
            3.3, 4.5, 5.6, 6.4, 7.0, 7.5, 7.9, 8.3, 8.6, 8.9, 9.2, 9.4, 9.6, 9.9, 10.1, 10.3, 10.5, 10.7, 10.9, 11.1, 11.3, 11.5, 11.8, 12.0, 12.2, 
            12.4, 12.5, 12.7, 12.9, 13.1, 13.3, 13.5, 13.7, 13.8, 14.0, 14.2, 14.3, 14.5, 14.7, 14.8, 15.0, 15.2, 15.3, 15.5, 15.7, 15.8, 16.0, 16.2, 16.3, 
            16.5, 16.7, 16.8, 17.0, 17.2, 17.3, 17.5, 17.7, 17.8, 18.0, 18.2, 18.3
        ];
        $whoMedianGirls = [
            3.2, 4.2, 5.1, 5.8, 6.4, 6.9, 7.3, 7.6, 7.9, 8.2, 8.5, 8.7, 8.9, 9.2, 9.4, 9.6, 9.8, 10.0, 10.2, 10.4, 10.6, 10.9, 11.1, 11.3, 11.5,
            11.7, 11.9, 12.1, 12.3, 12.5, 12.7, 12.9, 13.1, 13.3, 13.5, 13.7, 13.9, 14.0, 14.2, 14.4, 14.6, 14.8, 15.0, 15.2, 15.3, 15.5, 15.7, 15.9, 16.1,
            16.3, 16.5, 16.7, 16.9, 17.1, 17.3, 17.5, 17.7, 17.9, 18.1, 18.3, 18.5
        ];

        $medianLine = $this->record->jenis_kelamin === 'L' ? $whoMedianBoys : $whoMedianGirls;
        $color = $this->record->jenis_kelamin === 'L' ? '#4A90E2' : '#FF8FAB'; // Biru KMS Laki, Pink KMS Perempuan

        return [
            'datasets' => [
                [
                    'label' => 'Berat Anak (kg)',
                    'data' => $dataBeratBadan,
                    'borderColor' => '#000000',
                    'backgroundColor' => '#000000',
                    'borderWidth' => 3,
                    'pointRadius' => 4,
                    'spanGaps' => true, // Sambungkan titik meski ada bulan yang bolong (tidak nimbang)
                ],
                [
                    'label' => 'Garis Standar (Median WHO)',
                    'data' => $medianLine,
                    'borderColor' => $color,
                    'backgroundColor' => 'transparent',
                    'borderWidth' => 2,
                    'borderDash' => [5, 5],
                    'pointRadius' => 0,
                ],
            ],
            // Sumbu X adalah umur dalam bulan (0 sampai 60)
            'labels' => range(0, 60),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'x' => [
                    'title' => [
                        'display' => true,
                        'text' => 'Umur (Bulan)',
                    ],
                ],
                'y' => [
                    'title' => [
                        'display' => true,
                        'text' => 'Berat Badan (kg)',
                    ],
                    'min' => 0,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
