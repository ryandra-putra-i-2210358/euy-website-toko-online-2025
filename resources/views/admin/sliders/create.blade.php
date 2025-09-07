@extends('layouts.dashboard_admin')

@section('tittle-admin', 'Tambah Slider')

@include('component.navbar_admin')

@section('main')
    <div class="container">
        <h1 class="h3 mb-2 text-gray-800">Tambah slider Baru</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Error:</strong>
                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form action="{{ route('admin.sliders.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            {{-- <label for="image">Gambar Utama:</label>
            <input type="file" name="image" id="image" class="form-control" required> --}}

            <label for="image[]">Gambar Tambahan (maks. 5):</label>
            <input type="file" name="images[]" id="image[]" multiple class="form-control">

            <br>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.sliders.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>


@endsection