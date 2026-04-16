@extends('adminlte::page')

@section('title', 'Edit Member')

@section('content_header')
    <h1>Edit Member</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('member.update', $member->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="level">Level</label>
                    <input type="text" name="level" class="form-control" id="level" value="{{ $member->level }}" required>
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <input type="text" name="status" class="form-control" id="status" value="{{ $member->status }}" required>
                </div>

                <div class="form-group">
                    <label for="tanggal_daftar">Tanggal Daftar</label>
                    <input type="text" name="tanggal_daftar" class="form-control" id="tanggal_daftar" value="{{ $member->tanggal_daftar }}" required>
                </div>

                <div class="form-group">
                    <label for="masa_berlaku">Masa Berlaku</label>
                    <input type="text" name="masa_berlaku" class="form-control" id="masa_berlaku" value="{{ $member->masa_berlaku }}" required>
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('member.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@stop