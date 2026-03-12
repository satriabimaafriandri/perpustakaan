<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // Memulai query dengan memanggil relasi user dan buku
        $query = Peminjaman::with(['user', 'buku']);

        // Mengambil input tanggal dari request
        $tgl_awal = $request->tgl_awal;
        $tgl_akhir = $request->tgl_akhir;

        // Logika Filter berdasarkan Rentang Tanggal
        if ($tgl_awal && $tgl_akhir) {
            // Memastikan format tanggal benar dan memfilter antara tgl_awal dan tgl_akhir
            $query->whereBetween('tanggal_peminjaman', [$tgl_awal, $tgl_akhir]);
        } elseif ($tgl_awal) {
            // Jika hanya tanggal awal yang diisi, filter dari tanggal tersebut sampai sekarang
            $query->where('tanggal_peminjaman', '>=', $tgl_awal);
        } elseif ($tgl_akhir) {
            // Jika hanya tanggal akhir yang diisi, filter semua data sampai tanggal tersebut
            $query->where('tanggal_peminjaman', '<=', $tgl_akhir);
        }

        // Mengambil data dengan urutan terbaru
        $laporan = $query->orderBy('tanggal_peminjaman', 'desc')->get();

        // Mengirimkan data ke view termasuk inputan tanggal agar form tetap terisi setelah klik filter
        return view('laporan.index', compact('laporan', 'tgl_awal', 'tgl_akhir'));
    }
}