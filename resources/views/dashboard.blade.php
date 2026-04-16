@extends('adminlte::page')

@section('title', 'Laundry Iyaahhhh')

@section('content_header')
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark font-weight-bold">
                    <i class="fas fa-soap mr-2 text-info"></i>Laundry Iyaahhhh
                </h1>
            </div>
            <div class="col-sm-6 text-right">
                <button class="btn btn-sm btn-info shadow-sm" onclick="window.location.reload();">
                    <i class="fas fa-sync-alt"></i> Update Data
                </button>
            </div>
        </div>
    </div>
@stop

@section('content')
<div class="container-fluid">
    
    {{-- Info Box Atas --}}
    <div class="row">
        <div class="col-md-4 col-sm-6 col-12">
            <div class="info-box shadow elevation-2">
                <span class="info-box-icon bg-gradient-primary elevation-1"><i class="fas fa-user-friends"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-muted">Total Pelanggan</span>
                    <span class="info-box-number" style="font-size: 1.4rem;">{{ $total_pelanggan ?? 0 }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6 col-12">
            <div class="info-box shadow elevation-2">
                <span class="info-box-icon bg-gradient-info elevation-1"><i class="fas fa-id-badge"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-muted">Member Loyal</span>
                    <span class="info-box-number" style="font-size: 1.4rem;">{{ $total_member ?? 0 }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6 col-12">
            <div class="info-box shadow elevation-2 border-left border-success">
                <span class="info-box-icon bg-gradient-success elevation-1"><i class="fas fa-money-bill-wave"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-muted">Total Seluruh Omzet</span>
                    <span class="info-box-number" style="font-size: 1.4rem;">Rp {{ number_format($pendapatan ?? 0, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Sisi Kiri: Monitoring Status Laundry --}}
        <div class="col-md-4">
            <div class="card card-outline card-info shadow border-radius-15">
                <div class="card-header border-0">
                    <h3 class="card-title font-weight-bold">Status Laundry</h3>
                </div>
                <div class="card-body">
                    @php
                        $total_all = ($status_baru + $status_proses + $status_selesai) ?: 1;
                        $p_baru = ($status_baru / $total_all) * 100;
                        $p_proses = ($status_proses / $total_all) * 100;
                        $p_selesai = ($status_selesai / $total_all) * 100;
                    @endphp

                    <div class="progress-group mb-4">
                        <span class="badge badge-info mb-1">Cucian Baru</span>
                        <span class="float-right text-bold">{{ $status_baru ?? 0 }}</span>
                        <div class="progress progress-sm rounded shadow-sm">
                            <div class="progress-bar bg-info" style="width: {{ $p_baru }}%"></div>
                        </div>
                    </div>

                    <div class="progress-group mb-4">
                        <span class="badge badge-warning text-white mb-1">Proses Cuci</span>
                        <span class="float-right text-bold">{{ $status_proses ?? 0 }}</span>
                        <div class="progress progress-sm rounded shadow-sm">
                            <div class="progress-bar bg-warning" style="width: {{ $p_proses }}%"></div>
                        </div>
                    </div>

                    <div class="progress-group mb-2">
                        <span class="badge badge-success mb-1">Siap Ambil</span>
                        <span class="float-right text-bold">{{ $status_selesai ?? 0 }}</span>
                        <div class="progress progress-sm rounded shadow-sm">
                            <div class="progress-bar bg-success" style="width: {{ $p_selesai }}%"></div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-block shadow-sm">
                        <i class="fas fa-plus-circle mr-1"></i> Buat Order Baru
                    </a>
                </div>
            </div>
        </div>

        {{-- Sisi Kanan: Tabel Transaksi Terbaru --}}
        <div class="col-md-8">
            <div class="card shadow border-radius-15">
                <div class="card-header border-0 bg-dark rounded-top-15">
                    <h3 class="card-title font-weight-bold">Aktivitas Terbaru</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table m-0 table-hover">
                            <thead class="bg-light text-uppercase text-xs">
                                <tr>
                                    <th class="pl-4">Nota</th>
                                    <th>Pelanggan</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-right pr-4">Nominal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transaksi_baru ?? [] as $t)
                                <tr>
                                    <td class="pl-4"><span class="text-primary font-weight-bold">#{{ $t->kode_transaksi }}</span></td>
                                    <td>{{ $t->pelanggan->nama_pelanggan ?? 'Umum' }}</td>
                                    <td class="text-center">
                                        @if($t->status_laundry == 'Baru')
                                            <span class="badge bg-info-gradient py-1 px-2">Baru</span>
                                        @elseif($t->status_laundry == 'Proses')
                                            <span class="badge bg-warning-gradient py-1 px-2 text-white">Proses</span>
                                        @else
                                            <span class="badge bg-success-gradient py-1 px-2">Selesai</span>
                                        @endif
                                    </td>
                                    <td class="text-right pr-4 text-bold text-success">
                                        Rp {{ number_format($t->total_bayar, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">Belum ada transaksi.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
    .border-radius-15 { border-radius: 15px !important; }
    .rounded-top-15 { border-top-left-radius: 15px !important; border-top-right-radius: 15px !important; }
    .bg-info-gradient { background: linear-gradient(45deg, #17a2b8, #3abaf4); color: white; border: none; }
    .bg-warning-gradient { background: linear-gradient(45deg, #ffc107, #ffdb6e); color: white; border: none; }
    .bg-success-gradient { background: linear-gradient(45deg, #28a745, #5dd377); color: white; border: none; }
    .info-box { border-radius: 12px; transition: transform 0.3s ease; }
    .info-box:hover { transform: translateY(-5px); box-shadow: 0 12px 24px rgba(0,0,0,0.12) !important; }
    .progress.rounded { border-radius: 10px; height: 10px; }
</style>
@stop