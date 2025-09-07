


@foreach($toys as $toy)
<h1 class="judul-toys">Toys</h1>
    <a href="{{ route('home.toys.detail', $toy->slug) }}" class="product-toys" style="text-decoration:none; color:inherit;">
        <div class="toys">
            <div class="toys-nya">
                <img src="{{ asset($toy->image) }}" alt="{{ $toy->name }}">
            </div>
            <div class="harga5">
                <div class="normal5">
                    <p class="nama5">{{ $toy->name }}</p>
                    <p class="baraha5">Rp {{ number_format($toy->price) }}</p>
                </div>
                <div class="coret">
                    <p>Rp {{ number_format($toy->price_coret) }}</p> {{-- harga coret (misalnya diskon 50%) --}}
                </div>
            </div>
        </div>
    </a>
@endforeach