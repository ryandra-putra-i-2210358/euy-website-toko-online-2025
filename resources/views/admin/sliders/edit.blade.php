@extends('layouts.dashboard_admin')

@section('tittle-admin', 'Edit Slider')

@include('component.navbar_admin')

@section('main')

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Product Peliharaan</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('admin.sliders.update', $slider->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Gambar Lama:</label><br>
        @if ($slider->image)
            <img src="{{ asset($slider->image) }}" width="150" class="mb-2"><br>
        @endif

        <label>Ganti Gambar Baru (opsional):</label>
        <input type="file" name="image" class="form-control mb-3">

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.sliders.index') }}" class="btn btn-secondary">Kembali</a>
    </form>

    {{-- Gambar Tambahan Lama --}}
</div>


@endsection