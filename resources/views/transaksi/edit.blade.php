@extends('adminlte::page')

@section('title', 'Edit Transaksi')

@section('content_header')
    <h1><i class="fas fa-edit mr-2"></i>Edit Transaksi</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-8">
        {{-- Menampilkan Error Validasi --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible shadow">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h5><i class="icon fas fa-ban"></i> Terjadi Kesalahan!</h5>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card card-primary card-outline shadow">
            <div class="card-header">
                <h3 class="card-title">Formulir Pembaruan Transaksi</h3>
            </div>
            
            <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="card-body">
                    {{-- Baris 1: Pelanggan --}}
                    <div class="form-group">
                        <label>Pelanggan</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            <select id="edit_pelanggan" name="pelanggan_id" class="form-control select2">
                                @foreach($pelanggans as $p)
                                    @php 
                                        $m = App\Models\Member::where('pelanggan_id', $p->id)->first(); 
                                    @endphp
                                    <option value="{{ $p->id }}" 
                                        data-level="{{ $m ? $m->level : 'Bukan Member' }}"
                                        {{ $transaksi->pelanggan_id == $p->id ? 'selected' : '' }}>
                                        {{ $p->nama_pelanggan }} {{ $m ? '['.ucfirst($m->level).']' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Baris 2: Layanan --}}
                    <div class="form-group">
                        <label>Layanan / Jasa</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-concierge-bell"></i></span>
                            </div>
                            <select id="edit_service" name="service_id" class="form-control">
                                @foreach($services as $s)
                                    <option value="{{ $s->id }}" data-harga="{{ $s->harga }}"
                                        {{ $transaksi->service_id == $s->id ? 'selected' : '' }}>
                                        {{ $s->layanan }} (Rp {{ number_format($s->harga, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        {{-- Baris 3: Berat --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Berat Cucian</label>
                                <div class="input-group">
                                    <input type="number" step="0.1" id="edit_berat" name="berat" class="form-control" value="{{ $transaksi->berat }}">
                                    <div class="input-group-append">
                                        <span class="input-group-text font-weight-bold">Kg</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Baris 4: Total Bayar (Readonly) --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Total Bayar (Estimasi)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-success text-white">Rp</span>
                                    </div>
                                    <input type="text" id="edit_total_bayar" class="form-control font-weight-bold text-danger" 
                                           value="{{ $transaksi->total_bayar }}" readonly>
                                </div>
                                <small class="text-muted">*Dihitung otomatis berdasarkan layanan & diskon.</small>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        {{-- Status Pembayaran --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Status Pembayaran</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-money-bill-wave"></i></span>
                                    </div>
                                    <select name="status_bayar" class="form-control">
                                        <option value="Lunas" {{ $transaksi->status_bayar == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                                        <option value="Belum Lunas" {{ $transaksi->status_bayar == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        {{-- Status Laundry --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Status Laundry</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-tshirt"></i></span>
                                    </div>
                                    <select name="status_laundry" class="form-control">
                                        <option value="baru" {{ $transaksi->status == 'baru' ? 'selected' : '' }}>Baru</option>
                                        <option value="proses" {{ $transaksi->status == 'proses' ? 'selected' : '' }}>Proses</option>
                                        <option value="selesai" {{ $transaksi->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer text-right">
                    <a href="{{ route('transaksi.index') }}" class="btn btn-default mr-2">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-save mr-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Info Diskon --}}
    <div class="col-md-4">
        <div class="card card-info shadow">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-info-circle mr-2"></i>Info Diskon Member</h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm">
                    <thead>
                        <tr><th>Level</th><th>Diskon</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>Gold</td><td><span class="badge badge-success">15%</span></td></tr>
                        <tr><td>Platinum</td><td><span class="badge badge-warning">10%</span></td></tr>
                        <tr><td>Silver</td><td><span class="badge badge-primary">5%</span></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script>
$(document).ready(function() {
    function kalkulasiUlang() {
        let harga = $('#edit_service option:selected').data('harga') || 0;
        let berat = $('#edit_berat').val() || 0;
        let level = $('#edit_pelanggan option:selected').data('level');
        
        level = level ? level.toLowerCase() : '';
        let total = harga * berat;

        if (level === 'gold') total *= 0.85;
        else if (level === 'platinum') total *= 0.90;
        else if (level === 'silver') total *= 0.95;

        $('#edit_total_bayar').val(Math.round(total));
    }

    kalkulasiUlang();
    $('#edit_service, #edit_berat, #edit_pelanggan').on('change input', function() {
        kalkulasiUlang();
    });
});
</script>
@stop