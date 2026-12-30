<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PasienResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'posyandu_id' => $this->posyandu_id,
            'desa_id' => $this->desa_id,
            'nik' => $this->nik,
            'nama' => $this->nama,
            'jeniskelamin' => $this->jeniskelamin,
            'tanggal_lahir' => $this->tanggal_lahir ? \Carbon\Carbon::parse($this->tanggal_lahir)->translatedFormat('d F Y') : null,
            'nama_ibu' => $this->nama_ibu,
            'nama_ayah' => $this->nama_ayah,
            'no_hp' => $this->no_hp,
            'rt' => $this->rt,
            'rw' => $this->rw,
            'qr_uuid' => $this->qr_uuid,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
        ];
    }
}
