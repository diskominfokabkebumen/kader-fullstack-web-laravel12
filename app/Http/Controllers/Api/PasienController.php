<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pasien;
use App\Models\PengajuanKoreksi;

class PasienController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        
        if (!$user->posyandu_id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda tidak terkait dengan Posyandu manapun',
                'data' => null
            ], 403);
        }

        $query = Pasien::where('posyandu_id', $user->posyandu_id);

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'ilike', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        $pasiens = $query->paginate(20);

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil mengambil daftar pasien',
            'data' => \App\Http\Resources\PasienResource::collection($pasiens->items()),
            'meta' => [
                'current_page' => $pasiens->currentPage(),
                'last_page' => $pasiens->lastPage(),
                'per_page' => $pasiens->perPage(),
                'total' => $pasiens->total(),
            ]
        ]);
    }

    public function getByNik($nik)
    {
        $pasien = Pasien::where('nik', $nik)->first();

        if (!$pasien) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pasien tidak ditemukan',
                'data' => null
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil mengambil data pasien',
            'data' => new \App\Http\Resources\PasienResource($pasien)
        ]);
    }

    public function update(Request $request, $nik)
    {
        $pasien = Pasien::where('nik', $nik)->first();

        if (!$pasien) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pasien tidak ditemukan',
                'data' => null
            ], 404);
        }

        $validated = $request->validate([
            'nama' => 'sometimes|required|string|max:255',
            'jeniskelamin' => 'nullable|string',
            'kategori' => 'nullable|string',
            'tanggal_lahir' => 'sometimes|required|date',
            'nama_ibu' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'alasan_koreksi' => 'nullable|string'
        ]);

        if (array_key_exists('alasan_koreksi', $validated)) {
            // Jika suatu saat ada tabel log koreksi pasien, simpan ke sana
            // \App\Models\LogKoreksiPasien::create(['pasien_id' => $pasien->id, 'alasan' => $validated['alasan_koreksi'], ...]);
            unset($validated['alasan_koreksi']);
        }

        $pasien->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil memperbarui data pasien',
            'data' => new \App\Http\Resources\PasienResource($pasien)
        ]);
    }

    public function riwayat($nik)
    {
        $pasien = Pasien::where('nik', $nik)->first();

        if (!$pasien) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pasien tidak ditemukan',
                'data' => null
            ], 404);
        }

        $riwayat = $pasien->pemeriksaans()
                          ->with(['imunisasis', 'obats'])
                          ->select('id', 'pasien_id', 'berat_badan', 'tinggi_badan', 'lingkar_kepala', 'tanggal_pemeriksaan')
                          ->orderBy('tanggal_pemeriksaan', 'asc')
                          ->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil mengambil riwayat pemeriksaan KMS',
            'data' => [
                'riwayat_pertumbuhan' => \App\Http\Resources\RiwayatPemeriksaanResource::collection($riwayat)
            ]
        ]);
    }

    public function updateKoordinat(Request $request, $id)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $pasien = Pasien::find($id);

        if (!$pasien) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pasien tidak ditemukan',
                'data' => null
            ], 404);
        }

        $pasien->update([
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil memperbarui titik koordinat pasien',
            'data' => $pasien
        ]);
    }

    public function ajukanKoreksi(Request $request)
    {
        $request->validate([
            'pemeriksaan_id' => 'required|exists:pemeriksaans,id',
            'alasan_koreksi' => 'required|string',
            'nilai_revisi' => 'required|string',
        ]);

        $koreksi = PengajuanKoreksi::create([
            'pemeriksaan_id' => $request->pemeriksaan_id,
            'alasan_koreksi' => $request->alasan_koreksi,
            'nilai_revisi' => $request->nilai_revisi,
            'status' => 'pending',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Pengajuan koreksi berhasil dikirim dan menunggu review',
            'data' => $koreksi
        ], 201);
    }

    public function koreksiImunisasi(Request $request)
    {
        $request->validate([
            'pemeriksaan_id' => 'required|exists:pemeriksaans,id',
            'imunisasi_lama' => 'nullable|array',
            'imunisasi_baru' => 'nullable|array',
            'alasan_koreksi' => 'required|string',
        ]);

        $pemeriksaan = \App\Models\Pemeriksaan::find($request->pemeriksaan_id);

        $pemeriksaan->imunisasis()->sync($request->imunisasi_baru ?? []);

        $koreksi = PengajuanKoreksi::create([
            'pemeriksaan_id' => $request->pemeriksaan_id,
            'alasan_koreksi' => $request->alasan_koreksi,
            'nilai_revisi' => json_encode([
                'jenis_koreksi' => 'imunisasi',
                'imunisasi_lama' => $request->imunisasi_lama,
                'imunisasi_baru' => $request->imunisasi_baru,
            ]),
            'status' => 'disetujui', 
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Tindakan imunisasi berhasil dikoreksi',
            'data' => new \App\Http\Resources\RiwayatPemeriksaanResource($pemeriksaan->load('imunisasis', 'obats'))
        ], 200);
    }

    /**
     * POST /api/pasien
     * Endpoint untuk Kader mendaftarkan pasien baru
     */
    public function store(Request $request)
    {
        $user = $request->user() ?? auth()->user();

        // Validasi input dari HP (posyandu_id & desa_id opsional, akan diisi otomatis dari profil kader)
        $validated = $request->validate([
            'nik' => 'required|string|unique:pasiens,nik',
            'nama' => 'required|string|max:255',
            'jeniskelamin' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
            'kategori' => 'nullable|string',
            'alamat' => 'nullable|string',
            'nama_ibu' => 'nullable|string|max:255',
            'nama_ayah' => 'nullable|string|max:255',
            'no_hp' => 'nullable|string|max:20',
            'rt' => 'nullable|string|max:5',
            'rw' => 'nullable|string|max:5',
            'posyandu_id' => 'nullable|integer|exists:posyandus,id',
            'desa_id' => 'nullable|integer|exists:desas,id',
        ]);

        // Prioritaskan posyandu_id dari request (jika valid), fallback ke posyandu_id milik kader yang login
        $posyanduId = $validated['posyandu_id'] ?? $user?->posyandu_id ?? 110;
        $posyandu = \App\Models\Posyandu::find($posyanduId);
        $desaId = $validated['desa_id'] ?? $posyandu?->desa_id ?? 395;

        // Inject ID wilayah langsung di sisi backend tanpa bergantung pada teks alamat
        $validated['posyandu_id'] = $posyanduId;
        $validated['desa_id'] = $desaId;
        $validated['jeniskelamin'] = $validated['jeniskelamin'] ?? 'L';
        $validated['tanggal_lahir'] = $validated['tanggal_lahir'] ?? now()->toDateString();
        
        // Buat data pasien (qr_uuid akan di-generate otomatis oleh model Pasien)
        $pasien = Pasien::create($validated);

        // Kembalikan response JSON beserta URL untuk mengunduh/melihat QR Code
        return response()->json([
            'status' => 'success',
            'message' => 'Pasien berhasil didaftarkan.',
            'data' => new \App\Http\Resources\PasienResource($pasien),
            'qr_code_url' => url("/api/pasien/{$pasien->nik}/qr")
        ], 201);
    }

    /**
     * GET /api/pasien/{nik}/qr
     * Endpoint untuk merender/men-download gambar QR Code pasien
     */
    public function qrCode($nik)
    {
        $pasien = Pasien::where('nik', $nik)->firstOrFail();

        if (!$pasien->qr_uuid) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pasien ini tidak memiliki QR Code.',
                'data' => null
            ], 404);
        }

        // Generate QR Code format PNG
        $qr = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')
                ->size(300)
                ->margin(2)
                ->errorCorrection('M')
                ->generate($pasien->qr_uuid);

        return response($qr)->header('Content-Type', 'image/png');
    }

    public function grafik($nik)
    {
        $pasien = Pasien::where('nik', $nik)->first();

        if (!$pasien) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pasien tidak ditemukan',
                'data' => null
            ], 404);
        }

        // Menarik data pemeriksaan diurutkan dari yang paling lama ke terbaru
        $grafik = $pasien->pemeriksaans()
            ->orderBy('tanggal_pemeriksaan', 'asc')
            ->get([
                'berat_badan', 
                'tinggi_badan', 
                'lingkar_kepala', 
                'tanggal_pemeriksaan' // Ini untuk sumbu X (tanggal/waktu) di grafik
            ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Data grafik pertumbuhan berhasil ditarik',
            'data' => $grafik
        ]);
    }

    public function getByScan($identifier)
    {
        $identifier = trim((string) $identifier);
        $query = Pasien::where('qr_uuid', $identifier)
                        ->orWhere('nik', $identifier);
        if (is_numeric($identifier)) {
            $query->orWhere('id', (int) $identifier);
        }
        $pasien = $query->first();

        if (!$pasien) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pasien sasaran tidak ditemukan',
                'data' => null
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Data pasien ditemukan',
            'data' => [
                'id' => $pasien->id,
                'nik' => $pasien->nik,
                'nama' => $pasien->nama,
                'kategori' => $pasien->kategori ?? 'Balita',
                'jenis_kelamin' => $pasien->jeniskelamin ?? 'L',
                'tanggal_lahir' => $pasien->tanggal_lahir,
                'alamat' => $pasien->alamat ?? 'Posyandu Kenanga',
                'nama_ibu' => $pasien->nama_ibu ?? 'Ibu Sasaran',
                'gol_darah' => $pasien->gol_darah ?? 'O Rhesus (+)',
                'qr_uuid' => $pasien->qr_uuid,
            ]
        ]);
    }
}
