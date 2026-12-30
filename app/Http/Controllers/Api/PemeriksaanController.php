<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreKunjunganRequest;
use App\Models\Pemeriksaan;
use App\Models\Pasien;

class PemeriksaanController extends Controller
{
    public function store(StoreKunjunganRequest $request)
    {
        $validatedData = $request->validated();
        $pemeriksaansData = $validatedData['pemeriksaans'];
        
        $insertedRecords = [];
        $user = auth()->user();
        if (!$user->posyandu_id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda tidak terkait dengan Posyandu manapun',
                'data' => null
            ], 403);
        }

        $userId = $user->id;
        $posyanduId = $user->posyandu_id;

        // Gunakan transaksi DB agar jika terjadi kegagalan sistem di tengah proses, 
        // data tidak terpotong (all-or-nothing)
        \Illuminate\Support\Facades\DB::transaction(function () use ($pemeriksaansData, $userId, $posyanduId, &$insertedRecords) {
            foreach ($pemeriksaansData as $data) {
                $pasien = Pasien::where('nik', $data['nik'])->first();
                
                if ($pasien) {
                    $insertedRecords[] = Pemeriksaan::create([
                        'pasien_id' => $pasien->id,
                        'posyandu_id' => $posyanduId,
                        'tanggal_pemeriksaan' => $data['tanggal_pemeriksaan'], // Diambil dari input mobile (penting untuk offline-first)
                        'berat_badan' => $data['berat_badan'],
                        'tinggi_badan' => $data['tinggi_badan'],
                        'dapat_pmt' => $data['dapat_pmt'] ?? false,
                        'dapat_vitamin' => $data['dapat_vitamin'] ?? false,
                        'user_id' => $userId,
                    ]);
                }
            }
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil mensinkronisasi ' . count($insertedRecords) . ' data pemeriksaan (Offline Sync).',
            'data' => $insertedRecords
        ], 201);
    }
}
