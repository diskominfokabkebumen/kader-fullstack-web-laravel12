<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pemeriksaan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

class LaporanController extends Controller
{
    public function laporanHarian(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'tanggal' => 'required|date'
        ]);

        $tanggal = $request->tanggal;

        // Fetch records for the specified date and current user's posyandu
        $pemeriksaans = Pemeriksaan::with('pasien')
            // ->where('posyandu_id', $user->posyandu_id) // Dimatikan sementara untuk MVP/Data dummy
            ->whereDate('tanggal_pemeriksaan', $tanggal)
            ->get();

        if ($pemeriksaans->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tidak ada data pemeriksaan pada tanggal tersebut',
                'data' => null
            ], 404);
        }

        $filename = 'laporan_harian_' . $tanggal . '_' . time() . '.csv';
        return $this->generateCsv($pemeriksaans, $filename);
    }

    public function laporanMingguan(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_mulai'
        ]);

        $tanggal_mulai = $request->tanggal_mulai;
        $tanggal_akhir = $request->tanggal_akhir;

        $pemeriksaans = Pemeriksaan::with('pasien')
            // ->where('posyandu_id', $user->posyandu_id)
            ->whereBetween('tanggal_pemeriksaan', [$tanggal_mulai, $tanggal_akhir])
            ->get();

        if ($pemeriksaans->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tidak ada data pemeriksaan pada rentang tanggal tersebut',
                'data' => null
            ], 404);
        }

        $filename = 'laporan_mingguan_' . $tanggal_mulai . '_sd_' . $tanggal_akhir . '_' . time() . '.csv';
        return $this->generateCsv($pemeriksaans, $filename);
    }

    public function laporanBulanan(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2000|max:' . (date('Y') + 1)
        ]);

        $bulan = $request->bulan;
        $tahun = $request->tahun;

        $pemeriksaans = Pemeriksaan::with('pasien')
            // ->where('posyandu_id', $user->posyandu_id)
            ->whereMonth('tanggal_pemeriksaan', $bulan)
            ->whereYear('tanggal_pemeriksaan', $tahun)
            ->get();

        if ($pemeriksaans->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tidak ada data pemeriksaan pada bulan dan tahun tersebut',
                'data' => null
            ], 404);
        }

        $filename = 'laporan_bulanan_' . $bulan . '_' . $tahun . '_' . time() . '.csv';
        return $this->generateCsv($pemeriksaans, $filename);
    }

    private function generateCsv($pemeriksaans, $filename)
    {
        $directory = 'laporan';
        
        if (!Storage::exists($directory)) {
            Storage::makeDirectory($directory);
        }

        $filepath = storage_path('app/' . $directory . '/' . $filename);
        $file = fopen($filepath, 'w');

        // CSV Header
        fputcsv($file, ['ID Pemeriksaan', 'NIK Pasien', 'Nama Pasien', 'Tanggal Pemeriksaan', 'Berat Badan', 'Tinggi Badan', 'Lingkar Kepala', 'Status Gizi']);

        foreach ($pemeriksaans as $p) {
            fputcsv($file, [
                $p->id,
                $p->pasien->nik ?? '-',
                $p->pasien->nama ?? '-',
                $p->tanggal_pemeriksaan,
                $p->berat_badan,
                $p->tinggi_badan,
                $p->lingkar_kepala,
                $p->status_gizi ?? '-'
            ]);
        }

        fclose($file);

        // Generate download URL
        $downloadUrl = url('/api/laporan/download/' . $filename);

        return response()->json([
            'status' => 'success',
            'message' => 'Laporan berhasil di-generate',
            'data' => [
                'download_url' => $downloadUrl
            ]
        ]);
    }

    public function downloadLaporan($filename)
    {
        $path = storage_path('app/laporan/' . $filename);

        if (!file_exists($path)) {
            return response()->json([
                'status' => 'error',
                'message' => 'File tidak ditemukan',
                'data' => null
            ], 404);
        }

        return Response::download($path, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }
}
