@extends('adminlte::page')

@section('title', 'Data Member')

@section('content_header')
    <h1>Tambah Member</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Member</h3>
        <div class="card-tools">
            <a href="{{ route('member.create') }}" class="btn btn-primary btn-sm">Tambah Member</a>
        </div>
    </div>

    <div class="card-body pb-0">
            <form action="{{ route('pelanggan.index') }}" method="GET" class="mb-3">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama Pelanggan" value="{{ request('search') }}">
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
    <div class="card-body table-responsive p-0">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pelanggan</th>
                    <th>Level</th>
                    <th>Status</th>
                    <th>Masa Berlaku</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($members as $key => $member)
                <tr>
                    <td>{{ $members->firstItem() + $key }}</td>
                    <td>{{ $member->pelanggan->nama_pelanggan }}</td>
                    <td><span class="badge badge-info">{{ $member->level }}</span></td>
                    <td>{{ $member->status }}</td>
                    <td>{{ \Carbon\Carbon::parse($member->masa_berlaku)->format('d/m/Y') }}</td>
                    <td>
                        <a class="btn btn-info btn-sm" href="{{ route('member.show', $member->id) }}" title="Lihat">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('member.edit', $member->id) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('member.destroy', $member->id) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $members->links() }}
    </div>
</div>
@stop