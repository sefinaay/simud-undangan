<?php

namespace App\Http\Controllers;

use App\Models\Undangan;
use App\Models\Dosen;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Total Dosen Aktif
        $totalDosen = Dosen::where('status', 'aktif')->count();

        // Total Undangan Terkirim oleh user yang login
        $totalUndanganTerkirim = Undangan::where('user_id', auth()->id())
            ->where('status', 'terkirim')
            ->count();

        // Undangan Terkini (5 terbaru) - Map ke format yang diharapkan view
        $undanganTerkini = Undangan::where('user_id', auth()->id())
            ->with(['dosens'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($undangan) {
                return (object)[
                    'id' => $undangan->id,
                    'judul' => $undangan->judul_acara,
                    'tanggal_acara' => $undangan->tanggal_acara,
                    'waktu_mulai' => Carbon::parse($undangan->waktu_mulai)->format('H:i'),
                    'waktu_selesai' => $undangan->waktu_selesai ? Carbon::parse($undangan->waktu_selesai)->format('H:i') : 'Selesai',
                    'lokasi' => $undangan->tempat,
                    'status' => $undangan->created_at->diffInHours(now()) < 24 ? 'baru' : 'lama',
                    'dosen' => (object)[
                        'fakultas' => $undangan->dosens->first() ? $undangan->dosens->first()->fakultas : 'Fakultas Ilmu Komputer'
                    ],
                    'jumlah_dosen' => $undangan->dosens->count()
                ];
            });

        // Undangan Hari Ini
        $today = Carbon::today();
        $undanganHariIni = Undangan::where('user_id', auth()->id())
            ->whereDate('tanggal_acara', $today)
            ->with(['dosens'])
            ->orderBy('waktu_mulai', 'asc')
            ->get()
            ->map(function ($undangan) {
                return (object)[
                    'id' => $undangan->id,
                    'judul' => $undangan->judul_acara,
                    'waktu_mulai' => Carbon::parse($undangan->waktu_mulai)->format('H:i'),
                    'dosen' => (object)[
                        'fakultas' => $undangan->dosens->first() ? $undangan->dosens->first()->fakultas : 'Fakultas Ilmu Komputer'
                    ],
                    'jumlah_dosen' => $undangan->dosens->count()
                ];
            });

        return view('dashboard', compact(
            'totalDosen',
            'totalUndanganTerkirim',
            'undanganTerkini',
            'undanganHariIni'
        ));
    }
}