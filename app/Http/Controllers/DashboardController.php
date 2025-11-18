<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asset;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        // Total assets
        $totalAssets = Asset::count();

        // Assets by category
        $categories = Category::all();
        $assetsByCategory = [];
        foreach ($categories as $category) {
            $assetsByCategory[$category->category_name] = Asset::where('category_id', $category->id)->count();
        }

        // Assets by condition
        $conditions = ['baik', 'rusak', 'dalam perbaikan', 'belum ditentukan'];
        $assetsByCondition = [];
        foreach ($conditions as $condition) {
            if ($condition === 'belum ditentukan') {
                $assetsByCondition[$condition] = Asset::whereNull('condition')->orWhere('condition', '')->count();
            } else {
                $assetsByCondition[$condition] = Asset::where('condition', $condition)->count();
            }
        }

        // Detailed condition breakdown with categories
        $conditionDetails = [];
        foreach ($conditions as $condition) {
            if ($condition === 'belum ditentukan') {
                $conditionDetails[$condition] = Asset::whereNull('condition')->orWhere('condition', '')
                    ->with('category')
                    ->get()
                    ->groupBy('category.category_name')
                    ->map(function ($assets) {
                        return $assets->count();
                    });
            } else {
                $conditionDetails[$condition] = Asset::where('condition', $condition)
                    ->with('category')
                    ->get()
                    ->groupBy('category.category_name')
                    ->map(function ($assets) {
                        return $assets->count();
                    });
            }
        }

        return view('dashboard', compact('totalAssets', 'assetsByCategory', 'assetsByCondition', 'conditionDetails'));
    }
}
