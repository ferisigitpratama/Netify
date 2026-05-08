<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trouble; // Pastikan model Anda bernama Trouble
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        // Ambil filter bulan/tahun (default bulan sekarang)
        $bulan = $request->get('bulan', date('m'));
        $tahun = $request->get('tahun', date('Y'));
        
        $startDate = Carbon::createFromDate($tahun, $bulan, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();
        
        // Total menit dalam bulan tersebut
        $totalMenitSebulan = $startDate->diffInMinutes($endDate);

// 1. Ambil Top 5 Wilayah Paling Sering Gangguan
$topWilayah = DB::table('troubles')
    ->select('wilayah', DB::raw('COUNT(*) as jumlah'))
    ->whereBetween('created_at', [$startDate, $endDate])
    ->groupBy('wilayah')
    // Ubah orderByDesc('jumlah') menjadi DB::raw('COUNT(*) DESC') agar lolos strict mode
    ->orderBy(DB::raw('COUNT(*)'), 'desc')
    ->limit(5)
    ->get();


    // Tambahkan ini di bawah query $topWilayah Anda:
$maxWilayah = $topWilayah->max('jumlah') ?: 1;

// 2. Ambil Top 5 Problem Dominan
$topProblem = DB::table('troubles')
    ->select('reason', DB::raw('COUNT(*) as jumlah'))
    ->whereBetween('created_at', [$startDate, $endDate])
    ->groupBy('reason')
    // Lakukan hal yang sama untuk top problem
    ->orderBy(DB::raw('COUNT(*)'), 'desc')
    ->limit(5)
    ->get();

        // 3. Hitung SLA / Uptime %
        // Pastikan Anda memiliki kolom 'durasi_menit' atau hitung dari selisih waktu
        $totalMenitDown = DB::table('troubles')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('durasi_menit') ?? 0;

        $uptimePersen = (($totalMenitSebulan - $totalMenitDown) / $totalMenitSebulan) * 100;

        return view('rekap.index', compact(
            'topWilayah', 
            'topProblem', 
            'uptimePersen', 
            'totalMenitDown', 
            'startDate',
            'maxWilayah'
        ));
    }
}