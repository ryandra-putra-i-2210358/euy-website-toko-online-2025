@extends('layouts.dashboard_admin')

@section('tittle-admin', ' Edit Fashion')

@include('component.navbar_admin')

@section('main')
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Edit Product Pakaian</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form action="{{ route('admin.fashions.update', $fashion->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <label>Nama:</label>
            <input type="text" name="name" value="{{ old('name', $fashion->name) }}" class="form-control" required>

            <label>Harga:</label>
            <input type="number" step="0.01" name="price" value="{{ old('price', $fashion->price) }}" class="form-control" required>

            <label>Harga Coret:</label>
            <input type="number" step="0.01" name="price_coret" value="{{ old('price_coret', $fashion->price_coret) }}" class="form-control" required>

            <label>Stok:</label>
            <input type="number" name="stock" value="{{ old('stock', $fashion->stock) }}" class="form-control" required>

            <label>Deskripsi:</label>
            <textarea name="description" class="form-control">{{ old('description', $fashion->description) }}</textarea>

            <label>Gambar Utama (lama):</label><br>
            @if ($fashion->image)
                <img src="{{ asset($fashion->image) }}" width="150" class="mb-2"><br>
            @endif

            <label>Upload Gambar Utama Baru (opsional):</label>
            <input type="file" name="image" class="form-control mb-3">

            <label>Upload Gambar Tambahan Baru (opsional):</label>
            <input type="file" name="images[]" multiple class="form-control">

            <br>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('admin.fashions.index') }}" class="btn btn-secondary">Kembali</a>
        </form>

        {{-- Gambar Tambahan Lama --}}
        <hr>
        <h4>Gambar Tambahan Lama:</h4>
        <div class="d-flex flex-wrap">
            @foreach($fashion->images as $img)
                <div style="margin: 10px; text-align: center;">
                    <img src="{{ asset($img->image) }}" width="100">
                    <form action="{{ route('admin.fashions.image.destroy', $img->id) }}" method="POST" style="margin-top: 5px;">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus gambar ini?')">Hapus</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>

@endsection