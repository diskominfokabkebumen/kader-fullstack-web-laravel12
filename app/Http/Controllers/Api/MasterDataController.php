<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MasterPenyakit;
use App\Models\Puskesmas;

class MasterDataController extends Controller
{
    public function jenisImunisasi()
    {
        $data = \App\Models\MasterImunisasi::all();

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil mengambil master data jenis imunisasi.',
            'data' => \App\Http\Resources\MasterImunisasiApiResource::collection($data)
        ]);
    }

    public function jenisVitamin()
    {
        $data = \App\Models\MasterVitamin::select('id', 'nama', 'keterangan')->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil mengambil master data jenis vitamin.',
            'data' => \App\Http\Resources\MasterVitaminApiResource::collection($data)
        ]);
    }

    public function keluhan()
    {
        $data = [
            ['id' => 'SEHAT', 'nama' => 'Sehat (Tidak ada keluhan)'],
            ['id' => 'DEMAM', 'nama' => 'Demam / Panas'],
            ['id' => 'BATUK_PILEK', 'nama' => 'Batuk Pilek (ISPA)'],
            ['id' => 'DIARE', 'nama' => 'Diare / Mencret'],
            ['id' => 'RUAM', 'nama' => 'Ruam Kulit / Gatal'],
            ['id' => 'TIDAK_NAFSU_MAKAN', 'nama' => 'Tidak Nafsu Makan'],
            ['id' => 'LAINNYA', 'nama' => 'Lainnya (Rujuk Bidan)'],
        ];

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil mengambil master data keluhan.',
            'data' => $data
        ]);
    }

    public function penyakit()
    {
        $data = MasterPenyakit::select('id', 'nama', 'kode_icd10', 'kategori', 'urgensi')->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil mengambil master data penyakit.',
            'data' => \App\Http\Resources\MasterPenyakitResource::collection($data)
        ]);
    }

    public function puskesmas()
    {
        $data = Puskesmas::select('id', 'nama_puskesmas', 'kode_puskesmas', 'alamat', 'kecamatan_id', 'latitude', 'longitude')->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil mengambil master data puskesmas.',
            'data' => \App\Http\Resources\PuskesmasApiResource::collection($data)
        ]);
    }
}
