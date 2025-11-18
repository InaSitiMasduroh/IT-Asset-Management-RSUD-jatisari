@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h3>Data Inventory - {{ $category->category_name }}</h3>

    <!-- Filter and Search Form -->
    <div class="card mb-3">
        <div class="card-header">
            <h5>Filter dan Pencarian</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('inventory.category', ['kategori' => $category->category_name]) }}" class="row g-3">
                <div class="col-md-3">
                    <label for="search" class="form-label">Pencarian Umum</label>
                    <input type="text" class="form-control" id="search" name="search" value="{{ request('search') }}" placeholder="Cari di semua field...">
                </div>
                <div class="col-md-2">
                    <label for="manufacturer" class="form-label">Manufacturer</label>
                    <input type="text" class="form-control" id="manufacturer" name="manufacturer" value="{{ request('manufacturer') }}" placeholder="Manufacturer">
                </div>
                <div class="col-md-2">
                    <label for="model" class="form-label">Model</label>
                    <input type="text" class="form-control" id="model" name="model" value="{{ request('model') }}" placeholder="Model">
                </div>
                <div class="col-md-2">
                    <label for="ip_address" class="form-label">IP Address</label>
                    <input type="text" class="form-control" id="ip_address" name="ip_address" value="{{ request('ip_address') }}" placeholder="IP Address">
                </div>
                <div class="col-md-2">
                    <label for="location" class="form-label">Location</label>
                    <input type="text" class="form-control" id="location" name="location" value="{{ request('location') }}" placeholder="Location">
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">Filter</button>
                    <a href="{{ route('inventory.category', ['kategori' => $category->category_name]) }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="mb-3">
        <a href="{{ route('inventory.category', ['kategori' => $category->category_name]) }}?{{ http_build_query(request()->except(['export'])) }}&export=pdf" class="btn btn-primary">Cetak PDF {{ $category->category_name }}</a>
        <a href="{{ route('inventory.category', ['kategori' => $category->category_name]) }}?{{ http_build_query(request()->except(['export'])) }}&export=excel" class="btn btn-success">Export Excel {{ $category->category_name }}</a>
        <a href="{{ route('inventory.all') }}?export=pdf" class="btn btn-secondary">Cetak PDF Semua</a>
        <a href="{{ route('inventory.all') }}?export=excel" class="btn btn-info">Export Excel Semua</a>
        <button type="button" class="btn btn-danger" onclick="confirmDeleteAll('{{ $category->category_name }}')">
            <i class="fas fa-trash"></i> Hapus Semua {{ $category->category_name }}
        </button>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="inventoryTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Aset</th>
                            <th>Serial Number</th>
                            <th>Manufacturer</th>
                            <th>Model</th>
                            <th>Processor</th>
                            <th>RAM</th>
                            <th>VGA</th>
                            <th>Storage</th>
                            <th>OS</th>
                            <th>IP Address</th>
                            <th>SSID Access</th>
                            <th>Password WiFi</th>
                            <th>Type AP</th>
                            <th>IP Access</th>
                            <th>Channel</th>
                            <th>Password Admin</th>
                            <th>Firmware</th>
                            <th>Purchase Year</th>
                            <th>Location</th>
                            <th>User</th>
                            <th>Condition</th>
                            <th>Notes</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = 1; @endphp
                        @foreach($assets as $asset)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td>{{ $asset->asset_code }}</td>
                            <td>{{ $asset->serial_number }}</td>
                            <td>{{ $asset->manufacturer }}</td>
                            <td>{{ $asset->model }}</td>
                            <td>{{ $asset->processor }}</td>
                            <td>{{ $asset->ram }}</td>
                            <td>{{ $asset->vga }}</td>
                            <td>{{ $asset->storage }}</td>
                            <td>{{ $asset->os }}</td>
                            <td>
                                @if(!empty($asset->ip_address))
                                    <a href="http://{{ $asset->ip_address }}:8000/login" target="_blank" rel="noopener noreferrer">
                                        {{ $asset->ip_address }}:/8000/login
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $asset->ssid_access }}</td>
                            <td>{{ $asset->password_ssid }}</td>
                            <td>{{ $asset->type_access_point }}</td>
                            <td>{{ $asset->ip_access }}</td>
                            <td>{{ $asset->channel }}</td>
                            <td>{{ $asset->password }}</td>
                            <td>{{ $asset->firmware }}</td>
                            <td>{{ $asset->purchase_year }}</td>
                            <td>{{ $asset->location }}</td>
                            <td>{{ $asset->user }}</td>
                            <td>{{ $asset->condition }}</td>
                            <td>{{ $asset->notes }}</td>
                            <td>
                                <a href="{{ route('admin.assets.edit', $asset->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $asset->id }}, '{{ $asset->asset_code }}')">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#inventoryTable').DataTable();
});

function confirmDelete(assetId, assetCode) {
    if (confirm('Apakah Anda yakin ingin menghapus aset dengan kode ' + assetCode + '?')) {
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = '/admin/assets/' + assetId;

        var csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);

        var methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        form.appendChild(methodField);

        document.body.appendChild(form);
        form.submit();
    }
}

function confirmDeleteAll(categoryName) {
    if (confirm('Apakah Anda yakin ingin menghapus semua aset di kategori ' + categoryName + '?')) {
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = '/admin/assets/delete-all/' + encodeURIComponent(categoryName);

        var csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);

        var methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        form.appendChild(methodField);

        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection
