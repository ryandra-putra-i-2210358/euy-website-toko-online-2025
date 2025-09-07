@extends('layouts.dashboard_admin')
@section('tittle-admin', 'Edit Customer')

@section('main')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Customer</h1>
    <form action="{{ route('admin.userall.updateCustomer', $customer->id) }}" method="POST">
        @csrf @method('PUT')

        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="name" value="{{ $customer->name }}" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="{{ $customer->email }}" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.userall.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
