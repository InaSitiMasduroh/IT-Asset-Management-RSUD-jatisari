<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class ManageCategoryController extends Controller
{
    // Menampilkan daftar kategori
    public function index()
    {
        $categories = Category::all(); // ambil semua kategori
        return view('admin.manage_categories', compact('categories'));
    }

    // Menambahkan kategori baru
    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required|unique:categories,category_name',
            'prefix' => 'nullable|string|max:10|unique:categories,prefix',
            'field_set' => 'required|in:standard,network',
        ]);

        $prefix = $request->prefix ?: $this->getPrefix($request->category_name);

        Category::create([
            'category_name' => $request->category_name,
            'prefix' => $prefix,
            'field_set' => $request->field_set,
        ]);

        return redirect()->back()->with('success', 'Kategori berhasil ditambahkan!');
    }

    // Menghapus kategori
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->back()->with('success', 'Kategori berhasil dihapus!');
    }

    // Fungsi untuk menentukan prefix otomatis
    private function getPrefix($category_name)
    {
        return match(strtolower($category_name)) {
            'komputer' => 'PC',
            'monitor' => 'MON',
            'printer' => 'PRN',
            'perangkat jaringan' => 'NET',
            'access point' => 'AP',
            'switch' => 'SW',
            default => 'OTH', // Other/Default
        };
    }
}
