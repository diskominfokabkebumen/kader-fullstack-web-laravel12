<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PuskesmasApiResource extends JsonResource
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
            'nama_puskesmas' => $this->nama_puskesmas,
            'kode_puskesmas' => $this->kode_puskesmas,
            'alamat' => $this->alamat,
            'kecamatan_id' => $this->kecamatan_id,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'kecamatan' => $this->whenLoaded('kecamatan'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
