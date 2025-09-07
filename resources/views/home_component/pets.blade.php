
<div class="home-pets" id="judul-pets">
    <h1 class="judul-pets">Pets</h1>
    @foreach($pets as $pet)
        <a href="{{ route('home.pets.detail', $pet->slug) }}" class="product-pets" style="text-decoration:none; color:inherit;">
            <div class="pets">
                <div class="pets-nya">
                    <img src="{{ asset($pet->image) }}" alt="{{ $pet->name }}">
                </div>
                <div class="harga4">
                    <div class="normal4">
                        <p class="nama4">{{ $pet->name }}</p>
                        <p class="baraha4">Rp {{ number_format($pet->price) }}</p>
                    </div>
                    <div class="coret">
                        <p>Rp {{ number_format($pet->price_coret) }}</p> {{-- harga coret (misalnya diskon 50%) --}}
                    </div>
                </div>
            </div>
        </a>
    @endforeach
    
</div>