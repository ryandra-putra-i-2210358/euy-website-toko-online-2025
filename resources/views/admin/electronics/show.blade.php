@extends('layouts.dashboard_admin') {{-- Ganti sesuai layout dashboard/admin kamu --}}

@section('tittle-admin', 'Detail Product Electronic')
@include('component.navbar_admin')

@section('main')
<div class="container">
    <h1 class="h3 mb-2 text-gray-800">Detail Buah: {{ $electronic->name }}</h1>

    <div class="row">
        <div class="col-md-5">
            <h5>Gambar Utama:</h5>
            @if ($electronic->image)
                <img src="{{ asset($electronic->image) }}" class="img-fluid rounded" alt="{{ $electronic->name }}">
            @else
                <p class="text-muted">Tidak ada gambar utama.</p>
            @endif
        </div>

        <div class="col-md-7">
            <table class="table table-bordered">
                <tr>
                    <th>Nama</th>
                    <td>{{ $electronic->name }}</td>
                </tr>
                <tr>
                    <th>Harga</th>
                    <td>Rp {{ number_format($electronic->price, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Harga Coret</th>
                    <td>Rp {{ number_format($electronic->price_coret, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Stok</th>
                    <td>{{ $electronic->stock }}</td>
                </tr>
                <tr>
                    <th>Deskripsi</th>
                    <td>{{ $electronic->description }}</td>
                </tr>
                <tr>
                    <th>Slug</th>
                    <td>{{ $electronic->slug }}</td>
                </tr>
               
            </table>
        </div>
    </div>

    <hr>

    <h4>Gambar Tambahan:</h4>
    @if ($electronic->images->count())
        <div class="d-flex flex-wrap">
            @foreach ($electronic->images as $img)
                <div style="margin: 10px;">
                    <img src="{{ asset($img->image) }}" width="120" class="img-thumbnail">
                </div>
            @endforeach
        </div>
    @else
        <p class="text-muted">Tidak ada gambar tambahan.</p>
    @endif

    <a href="{{ route('admin.electronics.index') }}" class="btn btn-secondary mt-4">← Kembali ke daftar buah</a>
</div>



@endsection