@extends('adminlte::page')

@section('title', 'Tambah Transaksi')

@section('content_header')
    <h1><i class="fas fa-plus-circle mr-2 text-primary"></i>Tambah Transaksi Baru</h1>
@stop

@section('content')
    <div class="container-fluid">
        {{-- Menampilkan Error Validasi jika ada --}}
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

        <div class="card card-outline card-primary shadow">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">Formulir Transaksi</h3>
            </div>
            
            <div class="card-body">
                <form action="{{ route('transaksi.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        {{-- Kolom Kiri --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="pelanggan_id">Pelanggan</label>
                                <select name="pelanggan_id" id="pelanggan_id" class="form-control select2 @error('pelanggan_id') is-invalid @enderror" required>
                                    <option value="" data-level="Bukan Member" data-member-id="">-- Pilih Pelanggan --</option>
                                    @foreach($pelanggans as $p)
                                        @php
                                            $member = $p->member;
                                            $isMember = ($member && strtolower($member->status) == 'aktif');
                                            $level = $isMember ? $member->level : 'Bukan Member';
                                            $memberId = $isMember ? $member->id : '';
                                        @endphp
                                        <option value="{{ $p->id }}" 
                                                data-member-id="{{ $memberId }}" 
                                                data-level="{{ $level }}"
                                                {{ old('pelanggan_id') == $p->id ? 'selected' : '' }}>
                                            {{ $p->nama_pelanggan }} {{ $isMember ? '[' . strtoupper($level) . ']' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Status Member</label>
                                <input type="text" id="level_display" class="form-control" readonly style="background-color: #f8f9fa;" placeholder="Pilih pelanggan dahulu">
                                <input type="hidden" name="member_id" id="member_id_hidden">
                            </div>

                            <div class="form-group">
                                <label for="service_id">Layanan</label>
                                <select name="service_id" id="service_id" class="form-control @error('service_id') is-invalid @enderror" required>
                                    <option value="" data-harga="0">-- Pilih Layanan --</option>
                                    @foreach($services as $s)
                                        <option value="{{ $s->id }}" data-harga="{{ $s->harga }}" {{ old('service_id') == $s->id ? 'selected' : '' }}>
                                            {{ $s->layanan }} (Rp {{ number_format($s->harga) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Kolom Kanan --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="berat">Berat (Kg)</label>
                                <div class="input-group">
                                    <input type="number" name="berat" id="berat" class="form-control" value="{{ old('berat', 1) }}" min="0.1" step="0.1" required>
                                    <div class="input-group-append">
                                        <span class="input-group-text font-weight-bold">Kg</span>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="total_bayar">Total Bayar (Otomatis)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-success text-white font-weight-bold">Rp</span>
                                    </div>
                                    <input type="number" name="total_bayar" id="total_bayar" class="form-control font-weight-bold text-primary" readonly style="font-size: 1.5rem; height: auto;" value="{{ old('total_bayar', 0) }}">
                                </div>
                                <small id="info_diskon" class="text-success font-italic font-weight-bold"></small>
                            </div>

                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Status Pembayaran</label>
                                        <select name="status_bayar" class="form-control">
                                            <option value="Belum Lunas" {{ old('status_bayar') == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                                            <option value="Lunas" {{ old('status_bayar') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Status Laundry</label>
                                        <select name="status_laundry" class="form-control"> {{-- SUDAH DIPERBAIKI --}}
                                            <option value="Baru" {{ old('status_laundry') == 'Baru' ? 'selected' : '' }}>Baru</option>
                                            <option value="Proses" {{ old('status_laundry') == 'Proses' ? 'selected' : '' }}>Proses</option>
                                            <option value="Selesai" {{ old('status_laundry') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label>Tanggal Masuk</label>
                                        <input type="date" name="tanggal_masuk" class="form-control" value="{{ old('tanggal_masuk', date('Y-m-d')) }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 border-top pt-3 text-right">
                        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary btn-lg mr-2">
                            <i class="fas fa-times"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary btn-lg px-5">
                            <i class="fas fa-save mr-1"></i> Simpan Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop

@section('js')
<script>
    $(document).ready(function() {
        function kalkulasiLengkap() {
            const optPelanggan = $('#pelanggan_id').find(':selected');
            const optService = $('#service_id').find(':selected');

            const level = optPelanggan.data('level') || 'Bukan Member';
            const memberId = optPelanggan.data('member-id') || '';
            const hargaPerKg = parseFloat(optService.data('harga')) || 0;
            const berat = parseFloat($('#berat').val()) || 0;

            $('#level_display').val(level);
            $('#member_id_hidden').val(memberId);

            let total = hargaPerKg * berat;
            let pesanDiskon = "";

            const lvlClean = level.toString().toUpperCase().trim();
            if (lvlClean === 'GOLD') {
                total *= 0.85; 
                pesanDiskon = "✓ Member GOLD: Diskon 15% diterapkan";
            } else if (lvlClean === 'PLATINUM') {
                total *= 0.90; 
                pesanDiskon = "✓ Member PLATINUM: Diskon 10% diterapkan";
            } else if (lvlClean === 'SILVER') {
                total *= 0.95; 
                pesanDiskon = "✓ Member SILVER: Diskon 5% diterapkan";
            } else {
                pesanDiskon = "Harga Normal (Tanpa Diskon)";
            }

            $('#total_bayar').val(Math.round(total));
            $('#info_diskon').text(pesanDiskon);
        }

        // Trigger kalkulasi awal jika ada data old() (saat validasi gagal)
        kalkulasiLengkap();

        // Event listener
        $('#pelanggan_id, #service_id, #berat').on('change keyup input', function() {
            kalkulasiLengkap();
        });
    });
</script>
@stop