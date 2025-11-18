@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h3>Data Inventory - Semua Kategori</h3>

    <!-- Filter and Search Form -->
    <div class="card mb-3">
        <div class="card-header">
            <h5>Filter dan Pencarian</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('inventory.all') }}" class="row g-3">
                <div class="col-md-2">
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
                <div class="col-md-1">
                    <label for="condition" class="form-label">Condition</label>
                    <select class="form-control" id="condition" name="condition">
                        <option value="">Semua</option>
                        <option value="baik" {{ request('condition') == 'baik' ? 'selected' : '' }}>Baik</option>
                        <option value="rusak" {{ request('condition') == 'rusak' ? 'selected' : '' }}>Rusak</option>
                        <option value="dalam perbaikan" {{ request('condition') == 'dalam perbaikan' ? 'selected' : '' }}>Dalam Perbaikan</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="category" class="form-label">Kategori</label>
                    <select class="form-control" id="category" name="category">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->category_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">Filter</button>
                    <a href="{{ route('inventory.all') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="mb-3">
        <a href="{{ route('inventory.all') }}?{{ http_build_query(request()->except(['export'])) }}&export=pdf" class="btn btn-primary">Cetak PDF Semua</a>
        <a href="{{ route('inventory.all') }}?{{ http_build_query(request()->except(['export'])) }}&export=excel" class="btn btn-success">Export Excel Semua</a>
        <button type="button" class="btn btn-danger" onclick="confirmDeleteAll()">
            <i class="fas fa-trash"></i> Hapus Semua Aset
        </button>
    </div>

    @foreach($categories as $category)
    <div class="card mb-4">
        <div class="card-header">
            <h5>{{ $category->category_name }}</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            @if(in_array(strtolower($category->category_name), ['komputer', 'monitor', 'printer', 'jaringan']))
                            <th>No</th>
                            <th>Kode Aset</th>
                            @endif
                            <th>Serial Number</th>
                            <th>Manufacturer</th>
                            <th>Model</th>
                            <th>Processor</th>
                            <th>RAM</th>
                            <th>VGA</th>
                            <th>Storage</th>
                            <th>OS</th>
                            <th>IP Address</th>
                            <th>Purchase Year</th>
                            <th>Location</th>
                            <th>User</th>
                            <th>Condition</th>
                            <th>Notes</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $categoryAssets = $assets->where('category_id', $category->id); $no = 1; @endphp
                        @foreach($categoryAssets as $asset)
                        <tr>
                            @if(in_array(strtolower($category->category_name), ['komputer', 'monitor', 'printer', 'jaringan']))
                            <td>{{ $no++ }}</td>
                            <td>{{ $asset->asset_code }}</td>
                            @endif
                            <td>{{ $asset->serial_number }}</td>
                            <td>{{ $asset->manufacturer }}</td>
                            <td>{{ $asset->model }}</td>
                            <td>{{ $asset->processor }}</td>
                            <td>{{ $asset->ram }}</td>
                            <td>{{ $asset->vga }}</td>
                            <td>{{ $asset->storage }}</td>
                            <td>{{ $asset->os }}</td>
                            <td>@if($asset->ip_address)<a href="http://{{ $asset->ip_address }}:8000/login" target="_blank">{{ $asset->ip_address }}</a>@else{{ $asset->ip_address }}@endif</td>
                            <td>{{ $asset->purchase_year }}</td>
                            <td>{{ $asset->location }}</td>
                            <td>{{ $asset->user }}</td>
                            <td>{{ $asset->condition }}</td>
                            <td>{{ $asset->notes }}</td>
                            @if(in_array(strtolower($category->category_name), ['access point', 'switch']))
                            <td>{{ $asset->ssid_access }}</td>
                            <td>{{ $asset->password_ssid }}</td>
                            <td>{{ $asset->type_access_point }}</td>
                            <td>@if($asset->ip_access)<a href="http://{{ $asset->ip_access }}:8000/login" target="_blank">{{ $asset->ip_access }}</a>@else{{ $asset->ip_access }}@endif</td>
                            <td>{{ $asset->channel }}</td>
                            <td>{{ $asset->password }}</td>
                            <td>{{ $asset->firmware }}</td>
                            @endif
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
    @endforeach
</div>

<script>
function confirmDelete(assetId, assetCode) {
    if (confirm('Apakah Anda yakin ingin menghapus aset dengan kode ' + assetCode + '?')) {
        // Create a form to submit delete request
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = '/admin/assets/' + assetId;

        // Add CSRF token
        var csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);

        // Add method spoofing for DELETE
        var methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        form.appendChild(methodField);

        document.body.appendChild(form);
        form.submit();
    }
}

function confirmDeleteAll() {
    if (confirm('Apakah Anda yakin ingin menghapus SEMUA aset dari semua kategori?')) {
        // Create a form to submit delete all request
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = '/admin/assets/delete-all-assets';

        // Add CSRF token
        var csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);

        // Add method spoofing for DELETE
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
