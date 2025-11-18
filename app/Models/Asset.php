<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'asset_code',
        'serial_number',
        'manufacturer',
        'model',
        'processor',
        'ram',
        'vga',
        'storage',
        'os',
        'ip_address',
        'purchase_year',
        'location',
        'user',
        'condition',
        'notes',
        'ssid_access',
        'password_ssid',
        'type_access_point',
        'ip_access',
        'channel',
        'password',
        'firmware',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
