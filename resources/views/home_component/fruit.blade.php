<div class="home-fruits" id="judul-fruits">
    <h1 class="judul-fruits">Fruits</h1>
    @foreach($fruits as $fruit)
        <a href="{{ route('home.fruits.detail', $fruit->slug) }}" class="product-buah" style="text-decoration:none; color:inherit;">
            <div class="buah">
                <div class="gambar-nya">
                    <img src="{{ asset($fruit->image) }}" alt="{{ $fruit->name }}">
                </div>
                <div class="harga">
                    <div class="normal">
                        <p class="nama">{{ $fruit->name }}</p>
                        <p class="baraha">Rp {{ number_format($fruit->price) }}</p>
                    </div>
                    <div class="coret">
                        <p>Rp {{ number_format($fruit->price_coret) }}</p> {{-- harga coret (misalnya diskon 50%) --}}
                    </div>
                </div>
            </div>
        </a>
    @endforeach
    
</div>