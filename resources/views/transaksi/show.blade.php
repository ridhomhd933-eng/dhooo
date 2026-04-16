@extends('adminlte::page')

@section('title', 'Detail Transaksi')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Detail Transaksi: <strong>{{ $transaksi->kode_transaksi }}</strong></h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5><strong>Kepada:</strong></h5>
                    <p>
                        Nama: {{ $transaksi->pelanggan->nama_pelanggan }}<br>
                        Phone: {{ $transaksi->pelanggan->no_hp ?? '-' }}<br> Alamat: {{ $transaksi->pelanggan->alamat ?? '-' }}
                    </p>
                </div>

                <div class="col-md-6">
                    <h5><strong>Info Transaksi:</strong></h5>
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td>Layanan</td>
                            <td>: {{ $transaksi->service->layanan }}</td>
                        </tr>
                        <tr>
                            <td>Member</td>
                            <td>: {{ $transaksi->member->level ?? 'Bukan Member' }}</td>
                        </tr>
                        <tr>
                            <td>Tanggal Masuk</td>
                            <td>: {{ date('d/m/Y', strtotime($transaksi->tanggal_masuk)) }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <hr>

            <table class="table table-bordered">
                <thead class="bg-light">
                    <tr>
                        <th>Layanan</th>
                        <th class="text-center">Berat</th>
                        <th class="text-right">Harga Per Kg</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $transaksi->service->layanan }}</td>
                        <td class="text-center">{{ $transaksi->berat }} Kg</td>
                        <td class="text-right">Rp {{ number_format($transaksi->service->harga, 0, ',', '.') }}</td>
                        <td class="text-right font-weight-bold">Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>

            <div class="mt-4">
                <p>Status Laundry: <span class="badge badge-info">{{ $transaksi->status_laundry }}</span></p>
                <p>Status Bayar: <span class="badge {{ $transaksi->status_bayar == 'Lunas' ? 'badge-success' : 'badge-danger' }}">{{ $transaksi->status_bayar }}</span></p>
            </div>

            <div class="mt-3">
                <a href="{{ route('transaksi.index') }}" class="btn btn-default">Kembali</a>
                <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Print Nota</button>
            </div>
        </div>
    </div>
</div>
@endsection