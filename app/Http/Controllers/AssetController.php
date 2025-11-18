<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asset;
use App\Models\Category;
use App\Exports\AssetsExport;
use Maatwebsite\Excel\Facades\Excel;

class AssetController extends Controller
{
    // tampilkan form input aset
    public function create()
    {
        $categories = Category::all();
        return view('public.form-aset', compact('categories'));
    }

    // proses simpan data aset
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'   => 'nullable',
            'asset_code'    => 'nullable',
            'serial_number' => 'nullable',
            'manufacturer'  => 'nullable',
            'model'         => 'nullable',
            'processor'     => 'nullable',
            'ram'           => 'nullable',
            'vga'           => 'nullable',
            'storage'       => 'nullable',
            'os'            => 'nullable',
            'ip_address'    => 'nullable|ip',
            'purchase_year' => 'nullable|digits:4',
            'location'      => 'nullable',
            'user'          => 'nullable',
            'condition'     => 'nullable|in:baik,rusak,dalam perbaikan',
            'notes'         => 'nullable',
            'ssid_access'   => 'nullable',
            'password_ssid' => 'nullable',
            'type_access_point' => 'nullable',
            'ip_access'     => 'nullable',
            'channel'       => 'nullable',
            'password'      => 'nullable',
            'firmware'      => 'nullable',
        ]);

        Asset::create($validated);

        return redirect()->back()->with('success', 'Data aset berhasil disimpan!');

    }

    // tampilkan inventory berdasarkan kategori
    public function indexByCategory($kategori, Request $request)
    {
        $category = Category::where('category_name', $kategori)->firstOrFail();
        $query = Asset::where('category_id', $category->id)->with('category');

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('asset_code', 'like', '%' . $search . '%')
                  ->orWhere('serial_number', 'like', '%' . $search . '%')
                  ->orWhere('manufacturer', 'like', '%' . $search . '%')
                  ->orWhere('model', 'like', '%' . $search . '%')
                  ->orWhere('processor', 'like', '%' . $search . '%')
                  ->orWhere('ram', 'like', '%' . $search . '%')
                  ->orWhere('vga', 'like', '%' . $search . '%')
                  ->orWhere('storage', 'like', '%' . $search . '%')
                  ->orWhere('os', 'like', '%' . $search . '%')
                  ->orWhere('ip_address', 'like', '%' . $search . '%')
                  ->orWhere('location', 'like', '%' . $search . '%')
                  ->orWhere('user', 'like', '%' . $search . '%')
                  ->orWhere('condition', 'like', '%' . $search . '%')
                  ->orWhere('notes', 'like', '%' . $search . '%')
                  ->orWhere('ssid_access', 'like', '%' . $search . '%')
                  ->orWhere('password_ssid', 'like', '%' . $search . '%')
                  ->orWhere('type_access_point', 'like', '%' . $search . '%')
                  ->orWhere('ip_access', 'like', '%' . $search . '%')
                  ->orWhere('channel', 'like', '%' . $search . '%')
                  ->orWhere('password', 'like', '%' . $search . '%')
                  ->orWhere('firmware', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('manufacturer')) {
            $query->where('manufacturer', 'like', '%' . $request->manufacturer . '%');
        }

        if ($request->filled('model')) {
            $query->where('model', 'like', '%' . $request->model . '%');
        }

        if ($request->filled('ip_address')) {
            $query->where('ip_address', 'like', '%' . $request->ip_address . '%');
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        $assets = $query->get();

        if ($request->has('export')) {
            if ($request->export === 'pdf') {
                return $this->exportPdf($assets, $category->category_name);
            } elseif ($request->export === 'excel') {
                return $this->exportExcel($assets, $category->category_name);
            }
        }

        return view('inventory', compact('assets', 'category'));
    }

    // tampilkan semua inventory
    public function indexAll(Request $request)
    {
        $query = Asset::with('category');

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('asset_code', 'like', '%' . $search . '%')
                  ->orWhere('serial_number', 'like', '%' . $search . '%')
                  ->orWhere('manufacturer', 'like', '%' . $search . '%')
                  ->orWhere('model', 'like', '%' . $search . '%')
                  ->orWhere('processor', 'like', '%' . $search . '%')
                  ->orWhere('ram', 'like', '%' . $search . '%')
                  ->orWhere('vga', 'like', '%' . $search . '%')
                  ->orWhere('storage', 'like', '%' . $search . '%')
                  ->orWhere('os', 'like', '%' . $search . '%')
                  ->orWhere('ip_address', 'like', '%' . $search . '%')
                  ->orWhere('location', 'like', '%' . $search . '%')
                  ->orWhere('user', 'like', '%' . $search . '%')
                  ->orWhere('condition', 'like', '%' . $search . '%')
                  ->orWhere('notes', 'like', '%' . $search . '%')
                  ->orWhere('ssid_access', 'like', '%' . $search . '%')
                  ->orWhere('password_ssid', 'like', '%' . $search . '%')
                  ->orWhere('type_access_point', 'like', '%' . $search . '%')
                  ->orWhere('ip_access', 'like', '%' . $search . '%')
                  ->orWhere('channel', 'like', '%' . $search . '%')
                  ->orWhere('password', 'like', '%' . $search . '%')
                  ->orWhere('firmware', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('manufacturer')) {
            $query->where('manufacturer', 'like', '%' . $request->manufacturer . '%');
        }

        if ($request->filled('model')) {
            $query->where('model', 'like', '%' . $request->model . '%');
        }

        if ($request->filled('ip_address')) {
            $query->where('ip_address', 'like', '%' . $request->ip_address . '%');
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        if ($request->filled('user')) {
            $query->where('user', 'like', '%' . $request->user . '%');
        }

        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $assets = $query->get();
        $categories = Category::all();

        if ($request->has('export')) {
            if ($request->export === 'pdf') {
                return $this->exportPdf($assets, 'Semua Kategori');
            } elseif ($request->export === 'excel') {
                return $this->exportExcel($assets, 'Semua Kategori');
            }
        }

        return view('inventory_all', compact('assets', 'categories'));
    }

    // export PDF
    private function exportPdf($assets, $title)
    {
        $pdf = \PDF::loadView('pdf.inventory', compact('assets', 'title'))
                   ->setPaper('a4', 'landscape');
        return $pdf->download($title . '.pdf');
    }

    // export Excel
    private function exportExcel($assets, $title)
    {
        return Excel::download(new AssetsExport($assets), $title . '.xlsx');
    }

    // hapus aset
    public function destroy($id)
    {
        $asset = Asset::findOrFail($id);
        $asset->delete();

        return redirect()->back()->with('success', 'Aset berhasil dihapus!');
    }

    // hapus semua aset berdasarkan kategori
    public function destroyAllByCategory($categoryName)
    {
        $category = Category::where('category_name', $categoryName)->firstOrFail();
        Asset::where('category_id', $category->id)->delete();

        return redirect()->back()->with('success', 'Semua aset di kategori ' . $categoryName . ' berhasil dihapus!');
    }

    // hapus semua aset
    public function destroyAll()
    {
        Asset::query()->delete();

        return redirect()->back()->with('success', 'Semua aset berhasil dihapus!');
    }

    // API untuk mendapatkan kode aset berikutnya
    public function getNextAssetCode($categoryId)
    {
        $category = Category::findOrFail($categoryId);
        $lastAsset = Asset::where('category_id', $categoryId)
                         ->whereNotNull('asset_code')
                         ->where('asset_code', '!=', '')
                         ->orderByRaw("CAST(SUBSTRING(asset_code, " . (strlen($category->prefix) + 1) . ") AS UNSIGNED) DESC")
                         ->first();

        $nextNumber = 1;
        if ($lastAsset && $lastAsset->asset_code) {
            // Extract number from asset code (e.g., PC001 -> 1)
            $prefix = $category->prefix;
            if (str_starts_with($lastAsset->asset_code, $prefix)) {
                $numberPart = substr($lastAsset->asset_code, strlen($prefix));
                $number = (int) $numberPart;
                $nextNumber = $number + 1;
            }
        }

        $nextCode = $category->prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        return response()->json(['nextCode' => $nextCode]);
    }

    // tampilkan form edit aset
    public function edit($id)
    {
        $asset = Asset::findOrFail($id);
        $categories = Category::all();
        return view('admin.edit-asset', compact('asset', 'categories'));
    }

    // proses update data aset
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'category_id'   => 'nullable',
            'asset_code'    => 'nullable',
            'serial_number' => 'nullable',
            'manufacturer'  => 'nullable',
            'model'         => 'nullable',
            'processor'     => 'nullable',
            'ram'           => 'nullable',
            'vga'           => 'nullable',
            'storage'       => 'nullable',
            'os'            => 'nullable',
            'ip_address'    => 'nullable|ip',
            'purchase_year' => 'nullable|digits:4',
            'location'      => 'nullable',
            'user'          => 'nullable',
            'condition'     => 'nullable|in:baik,rusak,dalam perbaikan',
            'notes'         => 'nullable',
            'ssid_access'   => 'nullable',
            'password_ssid' => 'nullable',
            'type_access_point' => 'nullable',
            'ip_access'     => 'nullable',
            'channel'       => 'nullable',
            'password'      => 'nullable',
            'firmware'      => 'nullable',
        ]);

        $asset = Asset::findOrFail($id);
        $asset->update($validated);

        return redirect()->back()->with('success', 'Data aset berhasil diperbarui!');
    }
}
