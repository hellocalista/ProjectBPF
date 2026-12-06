<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\PesananPelanggan;
use App\Models\ProdukToko;
use App\Models\StokPenjual;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->input('periode', 'bulan');
        $salesQuery = PesananPelanggan::with('items')
            ->where('penjual_user_id', auth()->id())
            ->where('status', 'selesai');

        if ($period === 'hari') {
            $salesQuery->whereDate('created_at', today());
        } elseif ($period === 'tahun') {
            $salesQuery->whereYear('created_at', now()->year);
        } else {
            $period = 'bulan';
            $salesQuery->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year);
        }

        $finishedOrders = $salesQuery->get();
        $totalPemasukan = (int) $finishedOrders->sum('total_harga');
        $totalModal = (int) $finishedOrders->sum(fn ($order) => $order->items->sum(fn ($item) => $item->harga_modal_saat_transaksi * $item->jumlah));
        $totalKeuntungan = $totalPemasukan - $totalModal;
        $jumlahPesanan = PesananPelanggan::where('penjual_user_id', auth()->id())->count();
        $pesananMenunggu = PesananPelanggan::where('penjual_user_id', auth()->id())->whereIn('status', ['pending', 'diproses'])->count();
        $jumlahProduk = ProdukToko::where('penjual_user_id', auth()->id())->count();
        $jumlahStok = StokPenjual::where('penjual_user_id', auth()->id())->sum('stok');
        $pesananTerbaru = PesananPelanggan::with(['pelanggan', 'items'])
            ->where('penjual_user_id', auth()->id())
            ->latest()
            ->take(8)
            ->get();
        $produkTerlaris = $finishedOrders->flatMap->items
            ->groupBy('nama_produk_saat_transaksi')
            ->map(fn ($items, $nama) => ['nama' => $nama, 'jumlah' => $items->sum('jumlah')])
            ->sortByDesc('jumlah')
            ->take(5);

        $chartQuery = PesananPelanggan::where('penjual_user_id', auth()->id())->where('status', 'selesai');
        if ($period === 'hari') {
            $chartStart = today()->subDays(6);
            $chartOrders = $chartQuery->whereDate('created_at', '>=', $chartStart)->get(['total_harga', 'created_at']);
            $chartGrouped = $chartOrders->groupBy(fn ($order) => $order->created_at->format('Y-m-d'))->map(fn ($orders) => (int) $orders->sum('total_harga'));
            $chartLabels = [];
            $chartValues = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = today()->subDays($i);
                $key = $date->format('Y-m-d');
                $chartLabels[] = $date->format('d/m');
                $chartValues[] = $chartGrouped[$key] ?? 0;
            }
        } elseif ($period === 'tahun') {
            $chartStart = now()->startOfYear();
            $chartOrders = $chartQuery->whereDate('created_at', '>=', $chartStart)->get(['total_harga', 'created_at']);
            $chartGrouped = $chartOrders->groupBy(fn ($order) => $order->created_at->format('Y-m'))->map(fn ($orders) => (int) $orders->sum('total_harga'));
            $chartLabels = [];
            $chartValues = [];
            for ($month = 1; $month <= 12; $month++) {
                $date = Carbon::create(now()->year, $month, 1);
                $key = $date->format('Y-m');
                $chartLabels[] = $date->translatedFormat('M');
                $chartValues[] = $chartGrouped[$key] ?? 0;
            }
        } else {
            $chartStart = now()->startOfMonth();
            $chartOrders = $chartQuery->whereDate('created_at', '>=', $chartStart)->get(['total_harga', 'created_at']);
            $chartGrouped = $chartOrders->groupBy(fn ($order) => $order->created_at->format('Y-m-d'))->map(fn ($orders) => (int) $orders->sum('total_harga'));
            $chartLabels = [];
            $chartValues = [];
            for ($day = 1; $day <= now()->daysInMonth; $day++) {
                $date = Carbon::create(now()->year, now()->month, $day);
                $key = $date->format('Y-m-d');
                $chartLabels[] = $date->format('d');
                $chartValues[] = $chartGrouped[$key] ?? 0;
            }
        }

        return view('penjual.dashboard', compact(
            'period',
            'totalPemasukan',
            'totalModal',
            'totalKeuntungan',
            'jumlahPesanan',
            'pesananMenunggu',
            'jumlahProduk',
            'jumlahStok',
            'pesananTerbaru',
            'produkTerlaris',
            'chartLabels',
            'chartValues'
        ));
    }
}
