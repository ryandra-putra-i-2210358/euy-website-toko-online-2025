<div class="home">
    <div class="home-nav">
        <a href="#judul-fruits">Fruits</a>
        <a href="#judul-fashion">Fashion</a>
        <a href="#judul-electronic">Electronic</a>
        <a href="#judul-pets">Pets</a>
        <a href="#judul-toy">Toy</a>
        <a href="#judul-medicane">Medicane</a>

    </div>
    <div class="home-image-jumbo">
        <div class="slider">
            @foreach ($sliders as $image)
                <div class="slide">
                    <img src="{{ asset($image->image) }}" alt="">
                </div>
            @endforeach
        </div>

        <div class="dots">
            @foreach ($sliders as $index => $image)
                <span class="dot {{ $index == 0 ? 'active' : '' }}" onclick="currentSlide({{ $index }})"></span>
            @endforeach
        </div>
    </div>

</div>