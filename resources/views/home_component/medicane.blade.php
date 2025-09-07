<div class="home-medicane" id="judul-medicane">
    <h1 class="judul-medicane">Medicane</h1>


    

    @foreach($medicanes as $medicane)
        <a href="{{ route('home.medicanes.detail', $medicane->slug) }}" class="product-medicane" style="text-decoration:none; color:inherit;">
            <div class="medicane">
                <div class="medicane-nya">
                    <img src="{{ asset($medicane->image) }}" alt="{{ $medicane->name }}">
                </div>
                <div class="harga6">
                    <div class="normal6">
                        <p class="nama6">{{ $medicane->name }}</p>
                        <p class="baraha6">Rp {{ number_format($medicane->price) }}</p>
                    </div>
                    <div class="coret">
                        <p>Rp {{ number_format($medicane->price_coret) }}</p> {{-- harga coret (misalnya diskon 50%) --}}
                    </div>
                </div>
            </div>
        </a>
    @endforeach





</div>