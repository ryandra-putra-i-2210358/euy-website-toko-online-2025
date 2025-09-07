@extends('layouts.app')

@section('title', 'Electronic ')

@section('navbar')
    @include('component.navbar')
@endsection
    
@section('content')
     <div class="container-detail-product">
        
        {{-- Gambar utama --}}
        <div class="product-kanan">
            <h1 class="detail-h1">{{ $electronic->name }}</h1>

            <div class="jumbo-image">
                @if ($electronic->image)
                    <img src="{{ asset($electronic->image) }}" class="img-utama" alt="{{ $electronic->name }}">
                @endif
            </div>

            <div class="child-image">
                @if ($electronic->images->count())
                    {{-- <h5 class="mt-4">Gambar Product</h5> --}}
                    <div class="d-flex flex-wrap">
                        @foreach ($electronic->images as $img)
                            <img src="{{ asset($img->image) }}" class="image-other" width="100" style="border-radius: 10px;">
                        @endforeach
                    </div>
                @endif
                    
            </div>
            <a href="{{ route('index') }}" class="button-back"> ← Kembali ke Beranda</a>
            

        </div>


        <div class="product-kiri">
            <div>
                <h1><span class="text-success">Rp {{ number_format($electronic->price, 0, ',', '.') }}</span></h1>
                <div class="coret">
                    <p>Rp {{ number_format($electronic->price_coret, 0, ',', '.') }}</p> {{-- harga coret (misalnya diskon 50%) --}}
                </div>
                <p class="stock"><strong>Stok:</strong> {{ $electronic->stock }}</p>
            </div>
        
            <p class="description-detail">{!! nl2br(e($electronic->description)) !!}</p>

            <div class="tombol-all">

                <div class="checkout">
                    <a href="html.html">Checkout</a>
                </div>

                <div class="whistlist">
                    <a href="html.html">Whistlist</a>
                </div>

                <div class="keranjang">
                    <a href="html.html">Keranjang</a>
                </div>

            </div>
        
          
        </div>
    
        {{-- Harga dan stok --}}
         

    </div>





@endsection

@section('fotter')
    @include('component.fotter')
@endsection