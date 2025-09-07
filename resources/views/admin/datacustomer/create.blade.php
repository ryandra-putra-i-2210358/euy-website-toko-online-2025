@extends('layouts.dashboard_admin')

@section('tittle-admin', 'Tambah Data')

@include('component.navbar_admin')

@section('main')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Tambah Data Customer</h1>

    <form action="{{ route('admin.datacustomer.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="name">Nama</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>

        <div class="form-group">
            <label for="phone">Telepon</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
        </div>

        <div class="form-group">
            <label for="address">Alamat</label>
            <textarea name="address" class="form-control">{{ old('address') }}</textarea>
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <input type="text" name="status" class="form-control" value="{{ old('status') }}">
        </div>

        <div class="form-group">
            <label for="photo">Foto Profil</label>
            <input type="file" name="photo" class="form-control-file">
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.datacustomer.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
