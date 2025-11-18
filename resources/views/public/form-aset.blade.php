@extends('layouts.publik')

@section('content')
<div class="form-container">
    <div class="form-header">
        <h2>Form Input Aset</h2>
        <p>Masukkan detail aset IT dengan lengkap</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('assets.store') }}" method="POST" class="asset-form">
        @csrf

        <div class="form-section">
            <h4><i class="fas fa-tag"></i> Informasi Dasar</h4>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="category_id"><i class="fas fa-list"></i> Kategori</label>
                        <select name="category_id" id="category_id" class="form-control">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}" data-prefix="{{ $c->prefix }}">{{ $c->category_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="asset_code"><i class="fas fa-hashtag"></i> Kode Aset</label>
                        <input type="text" name="asset_code" id="asset_code" class="form-control" readonly placeholder="Pilih kategori terlebih dahulu">
                    </div>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h4><i class="fas fa-microchip"></i> Spesifikasi Hardware</h4>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="manufacturer"><i class="fas fa-industry"></i> Manufacturer</label>
                        <input type="text" name="manufacturer" class="form-control" placeholder="Contoh: Dell, HP, Lenovo">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="model"><i class="fas fa-cogs"></i> Model</label>
                        <input type="text" name="model" class="form-control" placeholder="Contoh: Inspiron 15 3000">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="serial_number"><i class="fas fa-barcode"></i> Serial Number</label>
                        <input type="text" name="serial_number" class="form-control" placeholder="Masukkan nomor seri">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="processor"><i class="fas fa-brain"></i> Processor</label>
                        <input type="text" name="processor" class="form-control" placeholder="Contoh: Intel Core i5-8250U">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="ram"><i class="fas fa-memory"></i> RAM</label>
                        <input type="text" name="ram" class="form-control" placeholder="Contoh: 8GB DDR4">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="vga"><i class="fas fa-palette"></i> VGA</label>
                        <input type="text" name="vga" class="form-control" placeholder="Contoh: NVIDIA GTX 1650">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="storage"><i class="fas fa-hdd"></i> Storage</label>
                        <input type="text" name="storage" class="form-control" placeholder="Contoh: 512GB SSD">
                    </div>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h4><i class="fas fa-desktop"></i> Sistem & Jaringan</h4>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="os"><i class="fab fa-windows"></i> Sistem Operasi</label>
                        <input type="text" name="os" class="form-control" placeholder="Contoh: Windows 10 Pro">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="ip_address"><i class="fas fa-network-wired"></i> IP Address</label>
                        <input type="text" name="ip_address" class="form-control" placeholder="Contoh: 192.168.1.100">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="ssid_access"><i class="fas fa-wifi"></i> SSID Access</label>
                        <input type="text" name="ssid_access" class="form-control" placeholder="Nama SSID WiFi">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="password_ssid"><i class="fas fa-lock"></i> Password WiFi</label>
                        <input type="password" name="password_ssid" class="form-control" placeholder="Password WiFi">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="type_access_point"><i class="fas fa-router"></i> Type Access Point</label>
                        <input type="text" name="type_access_point" class="form-control" placeholder="Contoh: TP-Link AC1200">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="ip_access"><i class="fas fa-network-wired"></i> IP Access</label>
                        <input type="text" name="ip_access" class="form-control" placeholder="IP Access Point">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="channel"><i class="fas fa-signal"></i> Channel</label>
                        <input type="text" name="channel" class="form-control" placeholder="Contoh: 6">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="password"><i class="fas fa-key"></i> Password Admin</label>
                        <input type="password" name="password" class="form-control" placeholder="Password admin">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="firmware"><i class="fas fa-code"></i> Firmware</label>
                        <input type="text" name="firmware" class="form-control" placeholder="Versi firmware">
                    </div>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h4><i class="fas fa-info-circle"></i> Informasi Tambahan</h4>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="purchase_year"><i class="fas fa-calendar-alt"></i> Tahun Pembelian</label>
                        <input type="number" name="purchase_year" class="form-control" placeholder="Contoh: 2023" min="2000" max="2030">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="location"><i class="fas fa-map-marker-alt"></i> Lokasi</label>
                        <input type="text" name="location" class="form-control" placeholder="Contoh: Ruang Server Lt.2">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="user"><i class="fas fa-user"></i> Pengguna Aset</label>
                        <input type="text" name="user" class="form-control" placeholder="Nama pengguna aset">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="condition"><i class="fas fa-check-circle"></i> Kondisi</label>
                        <select name="condition" class="form-control">
                            <option value="">-- Pilih Kondisi --</option>
                            <option value="baik">Baik</option>
                            <option value="rusak">Rusak</option>
                            <option value="dalam perbaikan">Dalam Perbaikan</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label for="notes"><i class="fas fa-sticky-note"></i> Catatan</label>
                <textarea name="notes" class="form-control" rows="3" placeholder="Catatan tambahan tentang aset ini"></textarea>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="fas fa-save"></i> Simpan Aset
            </button>
            <button type="reset" class="btn btn-secondary btn-lg">
                <i class="fas fa-undo"></i> Reset Form
            </button>
        </div>
    </form>
</div>

<!-- Tambahkan SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        timer: 3000,
        showConfirmButton: false,
        toast: true,
        position: 'top-end'
    });
</script>
@endif

<style>
.form-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 30px 20px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
}

.form-header {
    text-align: center;
    margin-bottom: 40px;
    color: white;
}

.form-header h2 {
    font-size: 2.5rem;
    font-weight: bold;
    margin-bottom: 10px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.form-header p {
    font-size: 1.1rem;
    opacity: 0.9;
}

.asset-form {
    background: white;
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    animation: slideInUp 0.6s ease-out;
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.form-section {
    margin-bottom: 40px;
    padding: 30px;
    background: #f8f9fa;
    border-radius: 15px;
    border-left: 5px solid #007bff;
    transition: all 0.3s ease;
}

.form-section:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

.form-section h4 {
    color: #007bff;
    margin-bottom: 25px;
    font-weight: bold;
    display: flex;
    align-items: center;
}

.form-section h4 i {
    margin-right: 10px;
    font-size: 1.2rem;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
}

.form-group label i {
    margin-right: 8px;
    color: #007bff;
    width: 16px;
}

.form-control {
    border: 2px solid #e9ecef;
    border-radius: 10px;
    padding: 12px 15px;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    transform: scale(1.02);
}

select.form-control {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236c757d' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 0.75rem center;
    background-size: 1.5em 1.5em;
}

.form-actions {
    text-align: center;
    margin-top: 50px;
    padding-top: 30px;
    border-top: 2px solid #e9ecef;
}

.btn {
    border-radius: 25px;
    padding: 12px 30px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
    margin: 0 10px;
}

.btn-primary {
    background: linear-gradient(45deg, #007bff, #0056b3);
    border: none;
    box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 123, 255, 0.4);
}

.btn-secondary {
    background: #6c757d;
    border: none;
}

.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-2px);
}

.alert {
    border-radius: 10px;
    border: none;
    animation: slideInFromTop 0.5s ease-out;
}

@keyframes slideInFromTop {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media (max-width: 768px) {
    .form-container {
        padding: 20px 10px;
    }
    
    .asset-form {
        padding: 20px;
    }
    
    .form-section {
        padding: 20px;
    }
    
    .row {
        margin: 0;
    }
    
    .col-md-6, .col-md-4 {
        padding: 0 10px;
    }
    
    .form-actions .btn {
        display: block;
        width: 100%;
        margin: 10px 0;
    }
}
</style>

<script>
document.getElementById('category_id').addEventListener('change', function() {
    var selectedOption = this.options[this.selectedIndex];
    var prefix = selectedOption.getAttribute('data-prefix');
    var assetCodeInput = document.getElementById('asset_code');

    if (prefix) {
        // Generate next number for this category
        fetch('/api/next-asset-code/' + this.value)
            .then(response => response.json())
            .then(data => {
                assetCodeInput.value = data.nextCode;
            })
            .catch(error => {
                console.error('Error fetching next asset code:', error);
                assetCodeInput.value = prefix + '001'; // Fallback
            });
    } else {
        assetCodeInput.value = '';
    }
});

// Add animation to form sections on scroll
document.addEventListener('DOMContentLoaded', function() {
    const sections = document.querySelectorAll('.form-section');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animationDelay = '0.2s';
                entry.target.style.animationFillMode = 'both';
            }
        });
    }, { threshold: 0.1 });
    
    sections.forEach(section => {
        observer.observe(section);
    });
});
</script>
@endsection