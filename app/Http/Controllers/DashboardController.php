<?php
namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $total_barang = Barang::count();
        $total_transaksi = Transaksi::count();
        $total_pelanggan = Pelanggan::count();
        $total_pendapatan = Transaksi::sum('total');

        $penjualan_harian = Transaksi::select(
            DB::raw('DATE(created_at) as tanggal'),
            DB::raw('SUM(total) as total_penjualan')
        )
        ->groupBy('tanggal')
        ->orderBy('tanggal', 'asc')
        ->take(7)
        ->get();

        $transaksiTerakhir = Transaksi::with(['user', 'pelanggan', 'diskon'])
            ->latest()
            ->take(5)
            ->get();

        // Tentukan target (ubah sesuai kebutuhan)
        $target_barang = 20;
        $target_transaksi = 20;
        $target_pelanggan = 50;
        $target_pendapatan = 900000000;

        // Hitung persentase (maks 100%)
        $persentase_barang = min(($total_barang / $target_barang) * 100, 100);
        $persentase_transaksi = min(($total_transaksi / $target_transaksi) * 100, 100);
        $persentase_pelanggan = min(($total_pelanggan / $target_pelanggan) * 100, 100);
        $persentase_pendapatan = min(($total_pendapatan / $target_pendapatan) * 100, 100);

        return view('home.dashboard', compact(
            'total_barang',
            'total_transaksi',
            'total_pelanggan',
            'total_pendapatan',
            'penjualan_harian',
            'transaksiTerakhir',
            'persentase_barang',
            'persentase_transaksi',
            'persentase_pelanggan',
            'persentase_pendapatan'
        ));
    }
}
