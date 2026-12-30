<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JadwalResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $hariMap = [
            'senin' => \Carbon\Carbon::MONDAY,
            'selasa' => \Carbon\Carbon::TUESDAY,
            'rabu' => \Carbon\Carbon::WEDNESDAY,
            'kamis' => \Carbon\Carbon::THURSDAY,
            'jumat' => \Carbon\Carbon::FRIDAY,
            'sabtu' => \Carbon\Carbon::SATURDAY,
            'minggu' => \Carbon\Carbon::SUNDAY,
        ];

        $tanggalEstimasi = null;

        if ($this->tanggal) {
            $tanggalEstimasi = \Carbon\Carbon::parse($this->tanggal)->format('Y-m-d');
        } elseif ($this->minggu_ke && $this->hari) {
            $hariStr = strtolower($this->hari);
            if (isset($hariMap[$hariStr])) {
                $tanggalEstimasi = \Carbon\Carbon::now()
                    ->startOfMonth()
                    ->nthOfMonth($this->minggu_ke, $hariMap[$hariStr])
                    ->format('Y-m-d');
            }
        }

        return [
            'id' => $this->id,
            'posyandu_id' => $this->posyandu_id,
            'tanggal_eksplisit' => $this->tanggal,
            'minggu_ke' => $this->minggu_ke,
            'hari' => $this->hari,
            'tanggal_estimasi' => $tanggalEstimasi,
        ];
    }
}
