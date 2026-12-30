<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pasien;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function getDashboardSummary(Request $request)
    {
        $user = auth()->user();
        $posyanduId = $user->posyandu_id;

        // Jika endpoint dipanggil oleh role yang tidak memiliki posyandu (misal super admin yang sedang test)
        if (!$posyanduId) {
            return response()->json([
                'status' => 'error',
                'message' => 'User tidak terikat dengan Posyandu manapun',
                'data' => null
            ], 400);
        }

        $now = Carbon::now();
        $limaTahunLalu = $now->copy()->subYears(5);
        $enamPuluhTahunLalu = $now->copy()->subYears(60);

        // 1. BALITA (Usia <= 5 tahun)
        $balitaQuery = Pasien::where('posyandu_id', $posyanduId)
            ->where('tanggal_lahir', '>=', $limaTahunLalu);
        $totalBalita = (clone $balitaQuery)->count();
        $balitaSudahTimbang = (clone $balitaQuery)->whereHas('pemeriksaans', function ($query) use ($now) {
            $query->whereMonth('tanggal_pemeriksaan', $now->month)
                  ->whereYear('tanggal_pemeriksaan', $now->year);
        })->count();
        $balitaBelumTimbang = max(0, $totalBalita - $balitaSudahTimbang);

        // 2. IBU HAMIL (Kategori Ibu Hamil atau tercatat sedang hamil pada pemeriksaan)
        $bumilQuery = Pasien::where('posyandu_id', $posyanduId)
            ->where(function ($q) {
                $q->whereIn('kategori', ['Ibu Hamil', 'ibu_hamil'])
                  ->orWhereHas('pemeriksaans', fn($pq) => $pq->where('sedang_hamil', 'Ya'));
            });
        $totalIbuHamil = (clone $bumilQuery)->count();
        $bumilSudahPeriksa = (clone $bumilQuery)->whereHas('pemeriksaans', function ($query) use ($now) {
            $query->whereMonth('tanggal_pemeriksaan', $now->month)
                  ->whereYear('tanggal_pemeriksaan', $now->year);
        })->count();
        $bumilBelumPeriksa = max(0, $totalIbuHamil - $bumilSudahPeriksa);

        // 3. LANSIA (Usia >= 60 tahun)
        $lansiaQuery = Pasien::where('posyandu_id', $posyanduId)
            ->where('tanggal_lahir', '<=', $enamPuluhTahunLalu);
        $totalLansia = (clone $lansiaQuery)->count();
        $lansiaSudahPeriksa = (clone $lansiaQuery)->whereHas('pemeriksaans', function ($query) use ($now) {
            $query->whereMonth('tanggal_pemeriksaan', $now->month)
                  ->whereYear('tanggal_pemeriksaan', $now->year);
        })->count();
        $lansiaBelumPeriksa = max(0, $totalLansia - $lansiaSudahPeriksa);

        $totalPasien = Pasien::where('posyandu_id', $posyanduId)->count();

        return response()->json([
            'status' => 'success',
            'message' => 'Data summary dashboard berhasil diambil',
            'data' => [
                // Metrik Global & Backward Compatibility untuk Mobile App
                'total_pasien' => $totalPasien,
                'total_balita' => $totalBalita,
                'total_ibu_hamil' => $totalIbuHamil,
                'total_lansia' => $totalLansia,
                'sudah_timbang_bulan_ini' => $balitaSudahTimbang,
                'belum_timbang_bulan_ini' => $balitaBelumTimbang,

                // Rincian 3 Sasaran Posyandu ILP
                'balita' => [
                    'total' => $totalBalita,
                    'sudah_periksa_bulan_ini' => $balitaSudahTimbang,
                    'belum_periksa_bulan_ini' => $balitaBelumTimbang,
                ],
                'ibu_hamil' => [
                    'total' => $totalIbuHamil,
                    'sudah_periksa_bulan_ini' => $bumilSudahPeriksa,
                    'belum_periksa_bulan_ini' => $bumilBelumPeriksa,
                ],
                'lansia' => [
                    'total' => $totalLansia,
                    'sudah_periksa_bulan_ini' => $lansiaSudahPeriksa,
                    'belum_periksa_bulan_ini' => $lansiaBelumPeriksa,
                ],
            ]
        ]);
    }

    public function getQrMassal(Request $request)
    {
        $user = auth()->user();
        $posyanduId = $user->posyandu_id;

        if (!$posyanduId) {
            return response()->json([
                'status' => 'error',
                'message' => 'User tidak terikat dengan Posyandu manapun',
                'data' => null
            ], 400);
        }

        $data = Pasien::where('posyandu_id', $posyanduId)
            ->select('nik', 'nama', 'qr_uuid')
            ->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Data QR massal berhasil diambil',
            'data' => $data
        ]);
    }

    public function getPeringatanDini(Request $request)
    {
        $user = auth()->user();
        $posyanduId = $user->posyandu_id;

        if (!$posyanduId) {
            return response()->json([
                'status' => 'error',
                'message' => 'User tidak terikat dengan Posyandu manapun',
                'data' => null
            ], 400);
        }

        $now = Carbon::now();
        $thisMonth = $now->month;
        $thisYear = $now->year;
        
        $lastMonthDate = $now->copy()->subMonth();
        $lastMonth = $lastMonthDate->month;
        $lastYear = $lastMonthDate->year;

        $limaTahunLalu = $now->copy()->subYears(5);
        $enamPuluhTahunLalu = $now->copy()->subYears(60);

        // 1. BALITA: Belum timbang 2 bulan berturut-turut
        $belum2Bulan = Pasien::where('posyandu_id', $posyanduId)
            ->where('tanggal_lahir', '>=', $limaTahunLalu)
            ->whereDoesntHave('pemeriksaans', function($q) use ($thisMonth, $thisYear) {
                $q->whereMonth('tanggal_pemeriksaan', $thisMonth)
                  ->whereYear('tanggal_pemeriksaan', $thisYear);
            })
            ->whereDoesntHave('pemeriksaans', function($q) use ($lastMonth, $lastYear) {
                $q->whereMonth('tanggal_pemeriksaan', $lastMonth)
                  ->whereYear('tanggal_pemeriksaan', $lastYear);
            })
            ->get()
            ->map(function($p) {
                return [
                    'nik' => $p->nik,
                    'nama' => $p->nama,
                    'kategori' => 'Balita',
                    'keterangan' => 'Belum timbang 2 bulan berturut-turut'
                ];
            })->toArray();

        // 2. BALITA: Berat badan turun (T)
        $turunBeratBadan = [];
        $balitaDitimbangDuaBulan = Pasien::where('posyandu_id', $posyanduId)
            ->where('tanggal_lahir', '>=', $limaTahunLalu)
            ->with([
                'pemeriksaans' => function($q) use ($thisMonth, $thisYear, $lastMonth, $lastYear) {
                    $q->where(function($q2) use ($thisMonth, $thisYear) {
                        $q2->whereMonth('tanggal_pemeriksaan', $thisMonth)
                           ->whereYear('tanggal_pemeriksaan', $thisYear);
                    })->orWhere(function($q2) use ($lastMonth, $lastYear) {
                        $q2->whereMonth('tanggal_pemeriksaan', $lastMonth)
                           ->whereYear('tanggal_pemeriksaan', $lastYear);
                    })->orderBy('tanggal_pemeriksaan', 'desc');
                }
            ])
            ->whereHas('pemeriksaans', function($q) use ($thisMonth, $thisYear) {
                $q->whereMonth('tanggal_pemeriksaan', $thisMonth)
                  ->whereYear('tanggal_pemeriksaan', $thisYear);
            })
            ->whereHas('pemeriksaans', function($q) use ($lastMonth, $lastYear) {
                $q->whereMonth('tanggal_pemeriksaan', $lastMonth)
                  ->whereYear('tanggal_pemeriksaan', $lastYear);
            })
            ->get();

        foreach ($balitaDitimbangDuaBulan as $pasien) {
            $pemeriksaanThisMonth = $pasien->pemeriksaans->first(fn($p) => Carbon::parse($p->tanggal_pemeriksaan)->month === $thisMonth && Carbon::parse($p->tanggal_pemeriksaan)->year === $thisYear);
            $pemeriksaanLastMonth = $pasien->pemeriksaans->first(fn($p) => Carbon::parse($p->tanggal_pemeriksaan)->month === $lastMonth && Carbon::parse($p->tanggal_pemeriksaan)->year === $lastYear);

            if ($pemeriksaanThisMonth && $pemeriksaanLastMonth && $pemeriksaanThisMonth->berat_badan < $pemeriksaanLastMonth->berat_badan) {
                $turunBeratBadan[] = [
                    'nik' => $pasien->nik,
                    'nama' => $pasien->nama,
                    'kategori' => 'Balita',
                    'keterangan' => 'Berat badan turun (T)'
                ];
            }
        }

        // 3. IBU HAMIL: Risiko Tinggi atau KEK (Kurang Energi Kronis)
        $bumilPeringatan = [];
        $bumilPasien = Pasien::where('posyandu_id', $posyanduId)
            ->where(function ($q) {
                $q->whereIn('kategori', ['Ibu Hamil', 'ibu_hamil'])
                  ->orWhereHas('pemeriksaans', fn($pq) => $pq->where('sedang_hamil', 'Ya'));
            })
            ->with(['pemeriksaans' => function($q) {
                $q->orderBy('tanggal_pemeriksaan', 'desc');
            }])
            ->get();

        foreach ($bumilPasien as $pasien) {
            $latest = $pasien->pemeriksaans->first();
            if ($latest) {
                if (in_array($latest->risiko_kehamilan, ['Risiko Tinggi', 'Sangat Tinggi'])) {
                    $bumilPeringatan[] = [
                        'nik' => $pasien->nik,
                        'nama' => $pasien->nama,
                        'kategori' => 'Ibu Hamil',
                        'keterangan' => 'Kehamilan Risiko Tinggi (' . $latest->risiko_kehamilan . ')'
                    ];
                } elseif ($latest->lingkar_lengan && $latest->lingkar_lengan < 23.5 && $latest->lingkar_lengan > 0) {
                    $bumilPeringatan[] = [
                        'nik' => $pasien->nik,
                        'nama' => $pasien->nama,
                        'kategori' => 'Ibu Hamil',
                        'keterangan' => 'Risiko KEK (LiLA ' . $latest->lingkar_lengan . ' cm)'
                    ];
                }
            }
        }

        // 4. LANSIA: Komplikasi PTM atau Kemandirian Bergantung
        $lansiaPeringatan = [];
        $lansiaPasien = Pasien::where('posyandu_id', $posyanduId)
            ->where('tanggal_lahir', '<=', $enamPuluhTahunLalu)
            ->with(['pemeriksaans' => function($q) {
                $q->orderBy('tanggal_pemeriksaan', 'desc');
            }])
            ->get();

        foreach ($lansiaPasien as $pasien) {
            $latest = $pasien->pemeriksaans->first();
            if ($latest) {
                if (in_array($latest->status_ptm_lansia, ['Komplikasi', 'Tidak Stabil']) || $latest->kemandirian_lansia === 'Bergantung') {
                    $alasan = $latest->status_ptm_lansia === 'Komplikasi' 
                        ? 'Komplikasi PTM' 
                        : ($latest->status_ptm_lansia === 'Tidak Stabil' ? 'PTM Tidak Stabil' : 'Kemandirian Bergantung');
                    $lansiaPeringatan[] = [
                        'nik' => $pasien->nik,
                        'nama' => $pasien->nama,
                        'kategori' => 'Lansia',
                        'keterangan' => 'Perhatian Lansia: ' . $alasan
                    ];
                }
            }
        }

        $data = array_merge($belum2Bulan, $turunBeratBadan, $bumilPeringatan, $lansiaPeringatan);

        return response()->json([
            'status' => 'success',
            'message' => 'Data peringatan dini berhasil diambil',
            'data' => $data
        ]);
    }
}

