@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h3>Edit Aset</h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.assets.update', $asset->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="category_id">Kategori</label>
                            <select name="category_id" id="category_id" class="form-control" required>
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ $asset->category_id == $category->id ? 'selected' : '' }}>
                                        {{ $category->category_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="asset_code">Kode Aset</label>
                            <input type="text" name="asset_code" id="asset_code" class="form-control" value="{{ $asset->asset_code }}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="serial_number">Serial Number</label>
                            <input type="text" name="serial_number" id="serial_number" class="form-control" value="{{ $asset->serial_number }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="manufacturer">Manufacturer</label>
                            <input type="text" name="manufacturer" id="manufacturer" class="form-control" value="{{ $asset->manufacturer }}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="model">Model</label>
                            <input type="text" name="model" id="model" class="form-control" value="{{ $asset->model }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="processor">Processor</label>
                            <input type="text" name="processor" id="processor" class="form-control" value="{{ $asset->processor }}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="ram">RAM</label>
                            <input type="text" name="ram" id="ram" class="form-control" value="{{ $asset->ram }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="vga">VGA</label>
                            <input type="text" name="vga" id="vga" class="form-control" value="{{ $asset->vga }}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="storage">Storage</label>
                            <input type="text" name="storage" id="storage" class="form-control" value="{{ $asset->storage }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="os">OS</label>
                            <input type="text" name="os" id="os" class="form-control" value="{{ $asset->os }}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="ip_address">IP Address</label>
                            <input type="text" name="ip_address" id="ip_address" class="form-control" value="{{ $asset->ip_address }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="purchase_year">Purchase Year</label>
                            <input type="number" name="purchase_year" id="purchase_year" class="form-control" value="{{ $asset->purchase_year }}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="ssid_access">SSID Access</label>
                            <input type="text" name="ssid_access" id="ssid_access" class="form-control" value="{{ $asset->ssid_access }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="password_ssid">Password SSID</label>
                            <input type="password" name="password_ssid" id="password_ssid" class="form-control" value="{{ $asset->password_ssid }}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="type_access_point">Type Access Point</label>
                            <input type="text" name="type_access_point" id="type_access_point" class="form-control" value="{{ $asset->type_access_point }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="ip_access">IP Access</label>
                            <input type="text" name="ip_access" id="ip_access" class="form-control" value="{{ $asset->ip_access }}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="channel">Channel</label>
                            <input type="text" name="channel" id="channel" class="form-control" value="{{ $asset->channel }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" name="password" id="password" class="form-control" value="{{ $asset->password }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="firmware">Firmware</label>
                            <input type="text" name="firmware" id="firmware" class="form-control" value="{{ $asset->firmware }}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="location">Location</label>
                            <input type="text" name="location" id="location" class="form-control" value="{{ $asset->location }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="user">User</label>
                            <input type="text" name="user" id="user" class="form-control" value="{{ $asset->user }}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="condition">Condition</label>
                            <select name="condition" id="condition" class="form-control">
                                <option value="">Pilih Kondisi</option>
                                <option value="baik" {{ $asset->condition == 'baik' ? 'selected' : '' }}>Baik</option>
                                <option value="rusak" {{ $asset->condition == 'rusak' ? 'selected' : '' }}>Rusak</option>
                                <option value="dalam perbaikan" {{ $asset->condition == 'dalam perbaikan' ? 'selected' : '' }}>Dalam Perbaikan</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="notes">Notes</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3">{{ $asset->notes }}</textarea>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Update Aset</button>
                <a href="{{ url()->previous() }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
