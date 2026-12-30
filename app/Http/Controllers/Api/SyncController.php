<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pasien;
use App\Models\Pemeriksaan;
use App\Models\Posyandu;

class SyncController extends Controller
{
    public function sync(Request $request)
    {
        $user = auth()->user();
        
        if (!$user->posyandu_id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda tidak terkait dengan Posyandu manapun',
                'data' => null
            ], 403);
        }

        $posyandu = Posyandu::find($user->posyandu_id);
        
        if (!$posyandu) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data Posyandu tidak ditemukan di sistem',
                'data' => null
            ], 404);
        }

        $request->validate([
            'pasien_baru' => 'nullable|array',
            'pasien_baru.*.nik' => 'required|string',
            'pasien_baru.*.nama' => 'required|string',
            'pasien_baru.*.tanggal_lahir' => 'required|date',
            'pasien_baru.*.nama_ibu' => 'nullable|string',
            
            'pemeriksaan_baru' => 'nullable|array',
            'pemeriksaan_baru.*.pasien_nik' => 'required|string',
            'pemeriksaan_baru.*.tanggal_pemeriksaan' => 'required|date',
            'pemeriksaan_baru.*.berat_badan' => 'required|numeric',
            'pemeriksaan_baru.*.tinggi_badan' => 'required|numeric',
            'pemeriksaan_baru.*.lingkar_kepala' => 'required|numeric',
            'pemeriksaan_baru.*.imunisasi_id' => 'nullable|array',
            'pemeriksaan_baru.*.imunisasi_id.*' => 'exists:master_imunisasi,id',
        ]);

        DB::beginTransaction();

        try {
            $insertedPasien = [];
            $insertedPemeriksaan = [];

            if ($request->has('pasien_baru') && is_array($request->pasien_baru)) {
                foreach ($request->pasien_baru as $p) {
                    $pasien = Pasien::firstOrCreate(
                        ['nik' => $p['nik']],
                        [
                            'nama' => $p['nama'],
                            'tanggal_lahir' => $p['tanggal_lahir'],
                            'nama_ibu' => $p['nama_ibu'] ?? null,
                            'jeniskelamin' => $p['jeniskelamin'] ?? 'L',
                            'posyandu_id' => $posyandu->id,
                            'desa_id' => $posyandu->desa_id,
                        ]
                    );
                    $insertedPasien[] = $pasien->id;
                }
            }

            if ($request->has('pemeriksaan_baru') && is_array($request->pemeriksaan_baru)) {
                foreach ($request->pemeriksaan_baru as $pem) {
                    $pasien = Pasien::where('nik', $pem['pasien_nik'])->first();
                    
                    if (!$pasien) {
                        throw new \Exception("Pasien dengan NIK {$pem['pasien_nik']} tidak ditemukan untuk sinkronisasi pemeriksaan.");
                    }

                    $pemeriksaan = Pemeriksaan::create([
                        'pasien_id' => $pasien->id,
                        'posyandu_id' => $posyandu->id,
                        'user_id' => $user->id,
                        'tanggal_pemeriksaan' => $pem['tanggal_pemeriksaan'],
                        'berat_badan' => $pem['berat_badan'],
                        'tinggi_badan' => $pem['tinggi_badan'],
                        'lingkar_kepala' => $pem['lingkar_kepala'],
                    ]);
                    
                    if (isset($pem['imunisasi_id']) && is_array($pem['imunisasi_id'])) {
                        $pemeriksaan->imunisasis()->sync($pem['imunisasi_id']);
                    }

                    $insertedPemeriksaan[] = $pemeriksaan->id;
                }
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Sinkronisasi offline berhasil',
                'data' => [
                    'pasien_tersinkronisasi' => count($insertedPasien),
                    'pemeriksaan_tersinkronisasi' => count($insertedPemeriksaan)
                ]
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Sinkronisasi gagal: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }
    public function syncPasien(Request $request)
    {
        $request->validate([
            'data' => 'required|array',
        ]);

        $syncedIds = [];

        foreach ($request->data as $item) {
            $kunci = !empty($item['nik'])
                ? ['nik' => $item['nik']]
                : ['nama' => $item['nama']];

            Pasien::updateOrCreate(
                $kunci,
                [
                    'nama'         => $item['nama'],
                    'nik'          => $item['nik'] ?? null,
                    'jeniskelamin' => $item['gender'] ?? null,
                    'alamat'       => $item['alamat'] ?? null,
                    'status'       => 'aktif',
                    'posyandu_id'  => $item['posyandu_id'] ?? auth()->user()?->posyandu_id ?? 110,
                ]
            );

            if (isset($item['id'])) {
                $syncedIds[] = $item['id'];
            }
        }

        return response()->json([
            'status'     => 'success',
            'message'    => count($syncedIds) . ' data pasien berhasil disinkronkan',
            'synced_ids' => $syncedIds,
        ], 200);
    }
}
