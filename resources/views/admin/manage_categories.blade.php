@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Manage Categories</h3>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Form Tambah Kategori -->
                    <form action="{{ route('admin.manage-categories.store') }}" method="POST" class="mb-4">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <input type="text" name="category_name" class="form-control" placeholder="Nama Kategori" required>
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="prefix" class="form-control" placeholder="Prefix (opsional, akan di-generate otomatis jika kosong)" maxlength="10">
                            </div>
                            <div class="col-md-3">
                                <select name="field_set" class="form-control">
                                    <option value="standard">Standard Fields</option>
                                    <option value="network">Network Fields</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary">Tambah Kategori</button>
                            </div>
                        </div>
                    </form>

                    <!-- Tabel Kategori -->
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Category</th>
                                <th>Prefix</th>
                                <th>Field Set</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                                <tr>
                                    <td>{{ $category->id }}</td>
                                    <td>{{ $category->category_name }}</td>
                                    <td>{{ $category->prefix }}</td>
                                    <td>{{ ucfirst($category->field_set) }}</td>
                                    <td>
                                        <form action="{{ route('admin.manage-categories.destroy', $category->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
