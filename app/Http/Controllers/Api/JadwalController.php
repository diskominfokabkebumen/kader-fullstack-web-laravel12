<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JadwalPosyandu;
use Carbon\Carbon;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if (!$user->posyandu_id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda tidak terkait dengan Posyandu manapun',
                'data' => null
            ], 403);
        }

        $jadwals = JadwalPosyandu::where('posyandu_id', $user->posyandu_id)->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil mengambil jadwal posyandu',
            'data' => \App\Http\Resources\JadwalResource::collection($jadwals)
        ]);
    }
}
