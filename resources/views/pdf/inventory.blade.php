<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            margin: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 8px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 3px;
            text-align: left;
            word-wrap: break-word;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        h1 {
            text-align: center;
            font-size: 14px;
            margin-bottom: 10px;
        }
        .narrow-col {
            width: 40px;
        }
        .medium-col {
            width: 60px;
        }
        .wide-col {
            width: 80px;
        }
    </style>
</head>
<body>
    <h1>Data Inventory - {{ $title }}</h1>

    <table>
        <thead>
            <tr>
                <th class="narrow-col">No</th>
                <th class="medium-col">Kode Aset</th>
                <th class="medium-col">Serial Number</th>
                <th class="medium-col">Manufacturer</th>
                <th class="medium-col">Model</th>
                <th class="medium-col">Processor</th>
                <th class="narrow-col">RAM</th>
                <th class="medium-col">VGA</th>
                <th class="medium-col">Storage</th>
                <th class="narrow-col">OS</th>
                <th class="medium-col">IP Address</th>
                <th class="narrow-col">Tahun Pembelian</th>
                <th class="medium-col">Location</th>
                <th class="medium-col">User</th>
                <th class="medium-col">Kondisi</th>
                <th class="wide-col">Notes</th>
                @if(isset($category) && in_array(strtolower($category->category_name), ['access point', 'switch']))
                <th class="medium-col">SSID Access</th>
                <th class="medium-col">Password SSID</th>
                <th class="medium-col">Type Access Point</th>
                <th class="medium-col">IP Access</th>
                <th class="narrow-col">Channel</th>
                <th class="medium-col">Password</th>
                <th class="medium-col">Firmware</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($assets as $index => $asset)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $asset->asset_code }}</td>
                <td>{{ $asset->serial_number }}</td>
                <td>{{ $asset->manufacturer }}</td>
                <td>{{ $asset->model }}</td>
                <td>{{ $asset->processor }}</td>
                <td>{{ $asset->ram }}</td>
                <td>{{ $asset->vga }}</td>
                <td>{{ $asset->storage }}</td>
                <td>{{ $asset->os }}</td>
                <td>{{ $asset->ip_address }}</td>
                <td>{{ $asset->purchase_year }}</td>
                <td>{{ $asset->location }}</td>
                <td>{{ $asset->user }}</td>
                <td>{{ $asset->condition }}</td>
                <td>{{ $asset->notes }}</td>
                @if(isset($category) && in_array(strtolower($category->category_name), ['access point', 'switch']))
                <td>{{ $asset->ssid_access }}</td>
                <td>{{ $asset->password_ssid }}</td>
                <td>{{ $asset->type_access_point }}</td>
                <td>{{ $asset->ip_access }}</td>
                <td>{{ $asset->channel }}</td>
                <td>{{ $asset->password }}</td>
                <td>{{ $asset->firmware }}</td>
                @endif
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
