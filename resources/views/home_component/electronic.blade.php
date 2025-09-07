<div class="home-electronic" id="judul-electronic">
    <h1 class="judul-electronic">Electronic</h1>

    @foreach($electronics as $electronic)
        <a href="{{ route('home.electronics.detail', $electronic->slug) }}" class="product-electronic" style="text-decoration:none; color:inherit;">
            <div class="electronic">
                <div class="electronic-nya">
                     <img src="{{ asset($electronic->image) }}" alt="{{ $electronic->name }}">
                </div>
                <div class="harga3">
                    <div class="normal3">
                        <p class="nama3">{{ $electronic->name }}</p>
                        <p class="baraha3">Rp {{ number_format($electronic->price) }}</p>
                    </div>
                    <div class="coret">
                        <p>Rp {{ number_format($electronic->price_coret) }}</p>
                    </div>
                </div>
            </div>
        </a>  
    @endforeach


</div>



