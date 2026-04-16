@extends('adminlte::page')
@section('title', 'Tambah Member')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('member.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Pilih Pelanggan</label>
                <select name="pelanggan_id" class="form-control @error('pelanggan_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach($pelanggans as $p)
                        <option value="{{ $p->id }}" {{ old('pelanggan_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->nama_pelanggan }} ({{ $p->no_hp }})
                        </option>
                    @endforeach
                </select>
                @error('pelanggan_id') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Level</label>
                <select name="level" id="level" class="form-control" required>
                    <option value="">-- Pilih Level --</option>
                    <option value="Silver" {{ old('level') == 'Silver' ? 'selected' : '' }}>Silver (3 Bulan)</option>
                    <option value="Platinum" {{ old('level') == 'Platinum' ? 'selected' : '' }}>Platinum (6 Bulan)</option>
                    <option value="Gold" {{ old('level') == 'Gold' ? 'selected' : '' }}>Gold (12 Bulan)</option>
                </select>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="Aktif">Aktif</option>
                    <option value="Tidak Aktif">Tidak Aktif</option>
                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Daftar</label>
                <input type="date" name="tanggal_daftar" id="tanggal_daftar" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>

            <div class="form-group">
                <label>Masa Berlaku</label>
                <input type="date" name="masa_berlaku" id="masa_berlaku" class="form-control" readonly required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@stop

@push('js')
<script>
    $(document).ready(function() {
        function hitungMasaBerlaku() {
            let level = $('#level').val();
            let tgl = $('#tanggal_daftar').val();
            if (!level || !tgl) return;

            let date = new Date(tgl);
            let bulan = level === 'Silver' ? 3 : (level === 'Platinum' ? 6 : 12);
            
            date.setMonth(date.getMonth() + bulan);
            $('#masa_berlaku').val(date.toISOString().split('T')[0]);
        }
        $('#level, #tanggal_daftar').on('change', hitungMasaBerlaku);
    });
</script>
@endpush