<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\Transaksi;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $role = Auth::user()->role;

        if ($role == 'administrator') {
            // --- DATA UNTUK KARTU STATISTIK ADMIN ---
            $jumlahMenu = Menu::count();
            $jumlahMeja = Pesanan::whereDate('created_at', today())->distinct()->count('nomor_meja');
            $pesananHariIni = Pesanan::whereDate('created_at', today())->count();
            $pendapatanHariIni = Transaksi::whereDate('created_at', today())->sum('total_harga');

            // --- LOGIKA UNTUK GRAFIK PENDAPATAN MINGGUAN ---
            $labels = [];
            $weeklyData = array_fill(0, 7, 0);
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i);
                $labels[] = $date->translatedFormat('l');
                $dailyTotal = Transaksi::whereDate('created_at', $date)->sum('total_harga');
                $weeklyData[6 - $i] = $dailyTotal;
            }
            $chartLabels = json_encode($labels);
            $chartData = json_encode($weeklyData);

            return view('admin.dashboard', compact(
                'jumlahMenu', 
                'jumlahMeja', 
                'pesananHariIni', 
                'pendapatanHariIni',
                'chartLabels',
                'chartData'
            ));

        } elseif ($role == 'kasir') {
            $transaksiHariIni = Transaksi::whereDate('created_at', today())->count();
            $pesananBelumBayar = Pesanan::whereNull('idtransaksi')->with(['user', 'menu'])->latest()->take(5)->get();
            $transaksiTerakhir = Transaksi::latest()->with('user')->take(5)->get();
            return view('kasir.dashboard', compact('transaksiHariIni', 'pesananBelumBayar', 'transaksiTerakhir'));

        } elseif ($role == 'waiter') {
            $waiterId = Auth::id();
            $pesananHariIni = Pesanan::where('iduser', $waiterId)->whereDate('created_at', today())->count();
            $pesananAktif = Pesanan::where('iduser', $waiterId)->whereNull('idtransaksi')->with(['pelanggan', 'menu'])->latest()->take(10)->get();
            return view('waiter.dashboard', compact('pesananHariIni', 'pesananAktif'));

        } elseif ($role == 'owner') {
            // --- DATA UNTUK KARTU STATISTIK OWNER (BULANAN) ---
            $pendapatanBulanIni = Transaksi::whereMonth('created_at', date('m'))
                                           ->whereYear('created_at', date('Y'))
                                           ->sum('total_harga');
            $transaksiBulanIni = Transaksi::whereMonth('created_at', date('m'))
                                          ->whereYear('created_at', date('Y'))
                                          ->count();
            $totalPelanggan = Pelanggan::count();
            $menuTerlarisData = Pesanan::select('idmenu', DB::raw('SUM(jumlah) as total_pesanan'))
                                        ->groupBy('idmenu')
                                        ->orderBy('total_pesanan', 'desc')
                                        ->first();
            $menuTerlaris = $menuTerlarisData ? Menu::find($menuTerlarisData->idmenu)->namamenu : 'Belum ada data';

            // --- LOGIKA UNTUK GRAFIK PENDAPATAN BULANAN ---
            $pendapatanBulanan = array_fill(0, 12, 0);
            $monthlyData = Transaksi::select(
                    DB::raw('MONTH(created_at) as bulan'),
                    DB::raw('SUM(total_harga) as total')
                )
                ->whereYear('created_at', date('Y'))
                ->groupBy('bulan')
                ->orderBy('bulan', 'asc')
                ->get();
            foreach ($monthlyData as $data) {
                $pendapatanBulanan[$data->bulan - 1] = $data->total;
            }
            $chartData = json_encode($pendapatanBulanan);

            return view('owner.dashboard', compact(
                'pendapatanBulanIni',
                'transaksiBulanIni',
                'totalPelanggan',
                'menuTerlaris',
                'chartData'
            ));

        } else {
            return redirect('/');
        }
    }
}