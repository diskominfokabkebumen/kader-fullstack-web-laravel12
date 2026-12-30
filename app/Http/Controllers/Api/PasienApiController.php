<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pasien;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PasienApiController extends Controller
{
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nik' => 'nullable|string|max:16',
                'nama' => 'required|string',
                'jeniskelamin' => 'nullable|string',
                'jenis_kelamin' => 'nullable|string',
                'tanggal_lahir' => 'nullable|string',
                'alamat' => 'nullable|string',
                'rt' => 'nullable|string',
                'rw' => 'nullable|string',
                'desa_id' => 'nullable|integer',
                'posyandu_id' => 'nullable|integer',
                'nama_ibu' => 'nullable|string',
                'nama_ayah' => 'nullable|string',
                'no_hp' => 'nullable|string',
                'status' => 'nullable|string',
            ]);

            $gender = $validated['jeniskelamin'] ?? $validated['jenis_kelamin'] ?? 'L';
            unset($validated['jenis_kelamin']);

            $posyanduId = $validated['posyandu_id']
                ?? $request->user()?->posyandu_id
                ?? User::whereNotNull('posyandu_id')->value('posyandu_id');

            $validated['jeniskelamin'] = $gender;
            $validated['qr_uuid'] = (string) Str::uuid();
            $validated['status'] = $validated['status'] ?? 'aktif';

            if ($posyanduId) {
                $validated['posyandu_id'] = $posyanduId;
                if (empty($validated['desa_id'])) {
                    $validated['desa_id'] = \App\Models\Posyandu::where('id', $posyanduId)->value('desa_id');
                }
            }

            $pasien = Pasien::create($validated);

            return response()->json([
                'status' => 'success',
                'message' => 'Data pasien berhasil disimpan ke server',
                'data' => $pasien,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyimpan data: ' . $e->getMessage(),
            ], 500);
        }
    }
}