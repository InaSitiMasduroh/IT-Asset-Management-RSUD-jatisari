<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create(['category_name' => 'Komputer', 'prefix' => 'PC', 'field_set' => 'standard']);
        Category::create(['category_name' => 'Monitor', 'prefix' => 'MON', 'field_set' => 'standard']);
        Category::create(['category_name' => 'Printer', 'prefix' => 'PRN', 'field_set' => 'standard']);
        Category::create(['category_name' => 'Perangkat Jaringan', 'prefix' => 'NET', 'field_set' => 'standard']);
        Category::create(['category_name' => 'Access Point', 'prefix' => 'AP', 'field_set' => 'network']);
        Category::create(['category_name' => 'Switch', 'prefix' => 'SW', 'field_set' => 'network']);
    }
}
