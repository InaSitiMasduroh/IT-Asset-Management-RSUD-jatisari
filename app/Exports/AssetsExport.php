<?php

namespace App\Exports;

use App\Models\Asset;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AssetsExport implements FromCollection, WithHeadings
{
    protected $assets;

    public function __construct($assets)
    {
        $this->assets = $assets;
    }

    public function collection()
    {
        return collect($this->assets)->map(function ($asset, $index) {
            $data = [
                'No' => $index + 1,
                'Kode Aset' => $asset->asset_code,
                'Serial Number' => $asset->serial_number,
                'Manufacturer' => $asset->manufacturer,
                'Model' => $asset->model,
                'Processor' => $asset->processor,
                'RAM' => $asset->ram,
                'VGA' => $asset->vga,
                'Storage' => $asset->storage,
                'OS' => $asset->os,
                'IP Address' => $asset->ip_address,
                'Tahun Pembelian' => $asset->purchase_year,
                'Location' => $asset->location,
                'User' => $asset->user,
                'Kondisi' => $asset->condition,
                'Note' => $asset->notes,
            ];

            // Add network fields only for Access Point and Switch categories
            if (isset($asset->category) && in_array(strtolower($asset->category->category_name), ['access point', 'switch'])) {
                $data['SSID Access'] = $asset->ssid_access;
                $data['Password SSID'] = $asset->password_ssid;
                $data['Type Access Point'] = $asset->type_access_point;
                $data['IP Access'] = $asset->ip_access;
                $data['Channel'] = $asset->channel;
                $data['Password'] = $asset->password;
                $data['Firmware'] = $asset->firmware;
            }

            return $data;
        });
    }

    public function headings(): array
    {
        $headings = [
            'No',
            'Kode Aset',
            'Serial Number',
            'Manufacturer',
            'Model',
            'Processor',
            'RAM',
            'VGA',
            'Storage',
            'OS',
            'IP Address',
            'Tahun Pembelian',
            'Location',
            'User',
            'Kondisi',
            'Note',
        ];

        // Add network headings only if there are assets from Access Point or Switch categories
        $hasNetworkFields = collect($this->assets)->some(function ($asset) {
            return isset($asset->category) && in_array(strtolower($asset->category->category_name), ['access point', 'switch']);
        });

        if ($hasNetworkFields) {
            $headings = array_merge($headings, [
                'SSID Access',
                'Password SSID',
                'Type Access Point',
                'IP Access',
                'Channel',
                'Password',
                'Firmware',
            ]);
        }

        return $headings;
    }
}
