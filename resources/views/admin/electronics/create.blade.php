@extends('layouts.dashboard_admin')

@section('tittle-admin', 'Tambah Data Electronic')

@include('component.navbar_admin')


@section('main')
     <div class="container">
         <h1 class="h3 mb-2 text-gray-800">Tambah Electronic Baru</h1>

         @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Error:</strong>
                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif


        <form action="{{ route('admin.electronics.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <label for="name">Nama:</label>
            <input type="text" name="name" id="name" class="form-control" required>

            <label for="price">Harga:</label>
            <input type="number" step="0.01" id="price" name="price" class="form-control" required>

            <label for="price_coret" >Harga Coret</label>
            <input type="number" step="0.01" id="price_coret" name="price_coret" class="form-control" required>
            
            <label for="stok">Stok:</label>
            <input type="number" id="stock" name="stock" class="form-control" required>

            <label for="description" >Deskripsi:</label>
            <textarea name="description" id="description" class="form-control"></textarea>

            <label for="image">Gambar Utama:</label>
            <input type="file" name="image" id="image" class="form-control" required>

            <label for="image[]">Gambar Tambahan (maks. 5):</label>
            <input type="file" name="images[]" id="image[]" multiple class="form-control">

            <br>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.electronics.index') }}" class="btn btn-secondary">Kembali</a>
        </form>




    </div>

@endsection