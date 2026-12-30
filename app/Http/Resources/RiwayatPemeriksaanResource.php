<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class RiwayatPemeriksaanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'tanggal_pemeriksaan' => $this->tanggal_pemeriksaan ? Carbon::parse($this->tanggal_pemeriksaan)->format('Y-m-d') : null,
            'berat_badan' => (float) $this->berat_badan,
            'tinggi_badan' => (float) $this->tinggi_badan,
            'lingkar_kepala' => (float) $this->lingkar_kepala,
            'imunisasi' => $this->whenLoaded('imunisasis', function() {
                return $this->imunisasis->map(function ($imunisasi) {
                    return [
                        'id' => $imunisasi->id,
                        'nama_imunisasi' => $imunisasi->nama,
                        'keterangan' => $imunisasi->pivot->keterangan ?? null,
                    ];
                });
            }),
            'obat' => $this->whenLoaded('obats', function() {
                return $this->obats->map(function ($obat) {
                    return [
                        'id' => $obat->id,
                        'nama_obat' => $obat->nama,
                        'satuan' => $obat->satuan,
                        'jumlah' => $obat->pivot->jumlah ?? null,
                        'aturan_pakai' => $obat->pivot->aturan_pakai ?? null,
                    ];
                });
            }),
        ];
    }
}
