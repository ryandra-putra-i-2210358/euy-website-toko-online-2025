@extends('layouts.dashboard_admin') {{-- Ganti sesuai layout dashboard/admin kamu --}}

@section('tittle-admin', 'Detail Product Mainan')

@include('component.navbar_admin')

@section('main')

<div class="container">
    <h1 class="h3 mb-2 text-gray-800">Detail Buah: {{ $toy->name }}</h1>

    <div class="row">
        <div class="col-md-5">
            <h5>Gambar Utama:</h5>
            @if ($toy->image)
                <img src="{{ asset($toy->image) }}" class="img-fluid rounded" alt="{{ $toy->name }}">
            @else
                <p class="text-muted">Tidak ada gambar utama.</p>
            @endif
        </div>

        <div class="col-md-7">
            <table class="table table-bordered">
                <tr>
                    <th>Nama</th>
                    <td>{{ $toy->name }}</td>
                </tr>
                <tr>
                    <th>Harga</th>
                    <td>Rp {{ number_format($toy->price, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Harga Coret</th>
                    <td>Rp {{ number_format($toy->price_coret, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Stok</th>
                    <td>{{ $toy->stock }}</td>
                </tr>
                <tr>
                    <th>Deskripsi</th>
                    <td>{{ $toy->description }}</td>
                </tr>
                <tr>
                    <th>Slug</th>
                    <td>{{ $toy->slug }}</td>
                </tr>
               
            </table>
        </div>
    </div>

    <hr>

    <h4>Gambar Tambahan:</h4>
    @if ($toy->images->count())
        <div class="d-flex flex-wrap">
            @foreach ($toy->images as $img)
                <div style="margin: 10px;">
                    <img src="{{ asset($img->image) }}" width="120" class="img-thumbnail">
                </div>
            @endforeach
        </div>
    @else
        <p class="text-muted">Tidak ada gambar tambahan.</p>
    @endif

    <a href="{{ route('admin.toys.index') }}" class="btn btn-secondary mt-4">← Kembali ke daftar buah</a>
</div>

@endsection