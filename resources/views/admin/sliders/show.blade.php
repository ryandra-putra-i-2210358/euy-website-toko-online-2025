@extends('layouts.dashboard_admin') {{-- Ganti sesuai layout dashboard/admin kamu --}}

@section('tittle-admin', 'Detail Product Peliharaan')

@include('component.navbar_admin')

@section('main')

    <div class="card shadow-sm p-4">
        <h5>ID: {{ $slider->id }}</h5>

        <p><strong>Gambar Slider:</strong></p>
        @if($slider->image)
            <img src="{{ asset($slider->image) }}" width="300" class="img-thumbnail mb-3">
        @else
            <p class="text-danger">Tidak ada gambar.</p>
        @endif

        <p><strong>Created at:</strong> {{ $slider->created_at->now()->setTimezone('Asia/Jakarta')->format('d-m-Y H:i:s') }}</p>
        <p><strong>Updated at:</strong> {{ $slider->updated_at->now()->setTimezone('Asia/Jakarta')->format('d-m-Y H:i:s')}}</p>

        <a href="{{ route('admin.sliders.edit', $slider->id) }}" class="btn btn-warning btn-sm m-2" style="width: 90px;">Edit</a>
        <a href="{{ route('admin.sliders.index') }}" class="btn btn-secondary btn-sm m-2" style="width: 90px;">Kembali</a>  

    </div>



@endsection