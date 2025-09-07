<div class="home-fashion" id="judul-fashion">
    <h1 class="judul-fashion">Fashion</h1>

    @foreach($fashions as $fashion)
        <a href="{{ route('home.fashions.detail', $fashion->slug) }}" class="product-fashion" style="text-decoration:none; color:inherit;">
            <div class="fashion">
                <div class="fashion-nya">
                     <img src="{{ asset($fashion->image) }}" alt="{{ $fashion->name }}">
                </div>
                <div class="harga2">
                    <div class="normal2">
                        <p class="nama2">{{ $fashion->name }}</p>
                        <p class="baraha2">Rp {{ number_format($fashion->price) }}</p>
                    </div>
                    <div class="coret">
                        <p>Rp {{ number_format($fashion->price_coret) }}</p>
                    </div>
                </div>
            </div>
        </a>  
    @endforeach
</div>

