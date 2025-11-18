@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="text-dark mb-1"><i class="fas fa-chart-line"></i> Dashboard Aset IT</h2>
            <p class="text-dark">Manajemen Perangkat dan Aset IT RSUD Jatisari</p>
        </div>
    </div>

    <!-- Summary Cards Row 1 -->
    <div class="row mb-4">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-gradient-primary">
                <div class="inner">
                    <h3>{{ $totalAssets }}</h3>
                    <p>Total Aset</p>
                </div>
                <div class="icon">
                    <i class="fas fa-database"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-gradient-info">
                <div class="inner">
                    <h3>{{ $assetsByCategory['Komputer'] ?? 0 }}</h3>
                    <p>Komputer</p>
                </div>
                <div class="icon">
                    <i class="fas fa-desktop"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-gradient-info">
                <div class="inner">
                    <h3>{{ $assetsByCategory['Monitor'] ?? 0 }}</h3>
                    <p>Monitor</p>
                </div>
                <div class="icon">
                    <i class="fas fa-tv"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-gradient-info">
                <div class="inner">
                    <h3>{{ $assetsByCategory['Perangkat Jaringan'] ?? 0 }}</h3>
                    <p>Perangkat Jaringan</p>
                </div>
                <div class="icon">
                    <i class="fas fa-network-wired"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Cards Row 2 -->
    <div class="row mb-4">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-gradient-info">
                <div class="inner">
                    <h3>{{ $assetsByCategory['Printer'] ?? 0 }}</h3>
                    <p>Printer</p>
                </div>
                <div class="icon">
                    <i class="fas fa-print"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-gradient-secondary">
                <div class="inner">
                    <h3>{{ $assetsByCategory['Access Point'] ?? 0 }}</h3>
                    <p>Access Point</p>
                </div>
                <div class="icon">
                    <i class="fas fa-wifi"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-gradient-secondary">
                <div class="inner">
                    <h3>{{ $assetsByCategory['Switch'] ?? 0 }}</h3>
                    <p>Switch</p>
                </div>
                <div class="icon">
                    <i class="fas fa-server"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-gradient-success">
                <div class="inner">
                    <h3>{{ $assetsByCondition['baik'] ?? 0 }}</h3>
                    <p>Kondisi Baik</p>
                </div>
                <div class="icon">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Cards Row 3 -->
    <div class="row mb-4">
        <div class="col-lg-4 col-6">
            <div class="small-box bg-gradient-danger">
                <div class="inner">
                    <h3>{{ $assetsByCondition['rusak'] ?? 0 }}</h3>
                    <p>Kondisi Rusak</p>
                </div>
                <div class="icon">
                    <i class="fas fa-times-circle"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-6">
            <div class="small-box bg-gradient-warning">
                <div class="inner">
                    <h3>{{ $assetsByCondition['dalam perbaikan'] ?? 0 }}</h3>
                    <p>Dalam Perbaikan</p>
                </div>
                <div class="icon">
                    <i class="fas fa-tools"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-6">
            <div class="small-box bg-gradient-secondary">
                <div class="inner">
                    <h3>{{ $assetsByCondition['belum ditentukan'] ?? 0 }}</h3>
                    <p>Belum Ditentukan</p>
                </div>
                <div class="icon">
                    <i class="fas fa-question-circle"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Condition Details Cards -->
    <div class="row mt-4">
      <div class="col-md-3">
        <div class="card">
          <div class="card-header bg-success">
            <h5 class="card-title text-white"><i class="fas fa-check-circle"></i> Kondisi Baik</h5>
          </div>
          <div class="card-body">
            <h3 class="text-success">{{ $assetsByCondition['baik'] ?? 0 }}</h3>
            <p class="mb-2">Total aset dalam kondisi baik</p>
            @if(isset($conditionDetails['baik']) && $conditionDetails['baik']->isNotEmpty())
              <small class="text-muted">
                @foreach($conditionDetails['baik'] as $category => $count)
                  {{ $category }}: {{ $count }}<br>
                @endforeach
              </small>
            @else
              <small class="text-muted">Tidak ada data</small>
            @endif
          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card">
          <div class="card-header bg-danger">
            <h5 class="card-title text-white"><i class="fas fa-times-circle"></i> Kondisi Rusak</h5>
          </div>
          <div class="card-body">
            <h3 class="text-danger">{{ $assetsByCondition['rusak'] ?? 0 }}</h3>
            <p class="mb-2">Total aset dalam kondisi rusak</p>
            @if(isset($conditionDetails['rusak']) && $conditionDetails['rusak']->isNotEmpty())
              <small class="text-muted">
                @foreach($conditionDetails['rusak'] as $category => $count)
                  {{ $category }}: {{ $count }}<br>
                @endforeach
              </small>
            @else
              <small class="text-muted">Tidak ada data</small>
            @endif
          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card">
          <div class="card-header bg-warning">
            <h5 class="card-title text-white"><i class="fas fa-tools"></i> Dalam Perbaikan</h5>
          </div>
          <div class="card-body">
            <h3 class="text-warning">{{ $assetsByCondition['dalam perbaikan'] ?? 0 }}</h3>
            <p class="mb-2">Total aset dalam perbaikan</p>
            @if(isset($conditionDetails['dalam perbaikan']) && $conditionDetails['dalam perbaikan']->isNotEmpty())
              <small class="text-muted">
                @foreach($conditionDetails['dalam perbaikan'] as $category => $count)
                  {{ $category }}: {{ $count }}<br>
                @endforeach
              </small>
            @else
              <small class="text-muted">Tidak ada data</small>
            @endif
          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card">
          <div class="card-header bg-secondary">
            <h5 class="card-title text-white"><i class="fas fa-question-circle"></i> Belum Ditentukan</h5>
          </div>
          <div class="card-body">
            <h3 class="text-dark">{{ $assetsByCondition['belum ditentukan'] ?? 0 }}</h3>
            <p class="mb-2">Total aset belum ditentukan kondisinya</p>
            @if(isset($conditionDetails['belum ditentukan']) && $conditionDetails['belum ditentukan']->isNotEmpty())
              <small class="text-muted">
                @foreach($conditionDetails['belum ditentukan'] as $category => $count)
                  {{ $category }}: {{ $count }}<br>
                @endforeach
              </small>
            @else
              <small class="text-muted">Tidak ada data</small>
            @endif
          </div>
        </div>
      </div>
    </div>

  </div>
@endsection
