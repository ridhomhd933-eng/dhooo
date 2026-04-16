@extends('adminlte::page')

@section('title', 'Tambah Transaksi')

@section('content_header')
    <h1>Tambah Transaksi</h1>
@stop
@section('content')
    <div class="card">
        {{-- Header dengan Style AdminLTE (Title di kiri, Tools di kanan) --}}
        <div class="card-header">
            <h3 class="card-title">Daftar Transaksi</h3>
            <div class="card-tools">
                <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Transaksi
                </a>
                				{{-- TOMBOL CETAK PDF --}}
         <a href="{{ route('transaksi.cetak-pdf') }}" class="btn btn-danger btn-sm" target="_blank">
              <i class="fas fa-file-pdf"></i> Cetak PDF
         </a>
            </div>
        </div>
        
        {{-- Bagian Pencarian & Alert (Diberi padding agar rapi) --}}
        <div class="card-body pb-0">
            <form action="{{ route('transaksi.index') }}" method="GET" class="mb-3">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama transaksi" value="{{ request('search') }}">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search"></i> Cari
                        </button>
                    </div>
                </div>
            </form>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
        </div>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Service</th>
                        <th>Berat</th>
                        <th>Total</th>
                        <th>Status Laundry</th>
                        <th>Status Bayar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaksis as $transaksi)
                    <tr>
                        <td><strong>{{ $transaksi->kode_transaksi }}</strong></td>
                        <td>{{ $transaksi->pelanggan->nama_pelanggan ?? 'Tidak Ada' }}</td>
                        <td>{{ $transaksi->service->layanan ?? 'Tidak Ada' }}</td>
                        <td>{{ $transaksi->berat }} Kg</td>
                        <td>Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge bg-{{ $transaksi->status_laundry == 'Selesai' ? 'success' : 'info' }}">
                                {{ $transaksi->status_laundry }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $transaksi->status_bayar == 'Lunas' ? 'bg-success' : 'bg-danger' }}">
                                {{ $transaksi->status_bayar }}
                            </span>
                        </td>
                        <td>
                            {{-- Tombol Detail (Icon Mata) --}}
                            <a href="{{ route('transaksi.show', $transaksi->id) }}" class="btn btn-info btn-sm" title="Lihat">
                                <i class="fas fa-eye"></i>
                            </a>

                            {{-- Tombol Edit (Icon Pensil) --}}
                            <a href="{{ route('transaksi.edit', $transaksi->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>

                            {{-- Tombol Hapus (Icon Sampah) --}}
                            <form action="{{ route('transaksi.destroy', $transaksi->id) }}" method="POST" style="display: inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?')" title="Hapus">
                                <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection