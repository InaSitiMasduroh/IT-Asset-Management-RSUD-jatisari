<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

App\Models\Asset::whereHas('category', function($q) {
    $q->whereIn('category_name', ['Komputer', 'Printer']);
})->delete();

echo "Deleted all Komputer and Printer assets.\n";
