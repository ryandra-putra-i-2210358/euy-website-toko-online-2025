@extends('layouts.dashboard_admin') {{-- Ganti sesuai layout dashboard/admin kamu --}}

@section('tittle-admin', 'Detail Product Obat')

@include('component.navbar_admin')

@section('main')

    <div class="container">
    <h2 class="mb-4">Detail Buah: {{ $medicane->name }}</h2>

    <div class="row">
        <div class="col-md-5">
            <h5>Gambar Utama:</h5>
            @if ($medicane->image)
                <img src="{{ asset($medicane->image) }}" class="img-fluid rounded" alt="{{ $medicane->name }}">
            @else
                <p class="text-muted">Tidak ada gambar utama.</p>
            @endif
        </div>

        <div class="col-md-7">
            <table class="table table-bordered">
                <tr>
                    <th>Nama</th>
                    <td>{{ $medicane->name }}</td>
                </tr>
                <tr>
                    <th>Harga</th>
                    <td>Rp {{ number_format($medicane->price, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Harga Coret</th>
                    <td>Rp {{ number_format($medicane->price_coret, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Stok</th>
                    <td>{{ $medicane->stock }}</td>
                </tr>
                <tr>
                    <th>Deskripsi</th>
                    <td>{{ $medicane->description }}</td>
                </tr>
                <tr>
                    <th>Slug</th>
                    <td>{{ $medicane->slug }}</td>
                </tr>
               
            </table>
        </div>
    </div>

    <hr>

    <h4>Gambar Tambahan:</h4>
    @if ($medicane->images->count())
        <div class="d-flex flex-wrap">
            @foreach ($medicane->images as $img)
                <div style="margin: 10px;">
                    <img src="{{ asset($img->image) }}" width="120" class="img-thumbnail">
                </div>
            @endforeach
        </div>
    @else
        <p class="text-muted">Tidak ada gambar tambahan.</p>
    @endif

    <a href="{{ route('admin.medicanes.index') }}" class="btn btn-secondary mt-4">← Kembali ke daftar buah</a>
</div>

@endsection