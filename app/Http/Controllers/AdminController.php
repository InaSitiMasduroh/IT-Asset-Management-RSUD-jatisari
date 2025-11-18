<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        // Hitung total aset dan kategori
        $totalAssets = Asset::count();
        $totalKomputer = Asset::where('category', 'Komputer')->count();
        $totalPrinter = Asset::where('category', 'Printer')->count();
        $totalJaringan = Asset::where('category', 'Perangkat Jaringan')->count();
        $totalMonitor = Asset::where('category', 'Monitor')->count();

        // Hitung kondisi
        $baik = Asset::where('condition', 'Baik')->count();
        $rusak = Asset::where('condition', 'Rusak')->count();
        $perbaikan = Asset::where('condition', 'Perbaikan')->count();

        return view('admin.dashboard', compact(
            'totalAssets', 'totalKomputer', 'totalPrinter', 'totalJaringan', 'totalMonitor',
            'baik', 'rusak', 'perbaikan'
        ));
    }
}
