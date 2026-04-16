@extends('adminlte::page')

@section('title', 'Detail Member')

@section('content_header')
    <h1>Detail Member: {{ $member->pelanggan->nama_pelanggan }}</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Informasi Lengkap Member</h3>
    </div>
    <div class="card-body">
        <div class="row">
            {{-- KOLOM KANAN: DATA --}}
            <div class="col-md-12">
                <table class="table table-striped table-bordered">
                    <tr>
                        <th style="width: 250px">Nama Pelanggan</th>
                        {{-- Mengambil nama dari relasi pelanggan --}}
                        <td><strong>{{ $member->pelanggan->nama_pelanggan }}</strong></td>
                    </tr>
                    <tr>
                        <th>Nomor HP</th>
                        <td>{{ $member->pelanggan->no_hp }}</td>
                    </tr>
                    <tr>
                        <th>Level Member</th>
                        <td>
                            @if($member->level == 'Gold')
                                <span class="badge badge-warning">Gold</span>
                            @elseif($member->level == 'Platinum')
                                <span class="badge badge-info">Platinum</span>
                            @else
                                <span class="badge badge-secondary">Silver</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <span class="badge {{ $member->status == 'Aktif' ? 'badge-success' : 'badge-danger' }}">
                                {{ $member->status }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Tanggal Daftar</th>
                        <td>{{ \Carbon\Carbon::parse($member->tanggal_daftar)->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <th>Masa Berlaku</th>
                        <td>{{ \Carbon\Carbon::parse($member->masa_berlaku)->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <th>Terdaftar Pada Sistem</th>
                        <td>{{ $member->created_at->format('d F Y (H:i)') }}</td>
                    </tr>
                </table>

                <div class="mt-4">
                    <a href="{{ route('member.edit', $member->id) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="{{ route('member.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@stop