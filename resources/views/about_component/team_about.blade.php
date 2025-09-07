 <div class="about-team">
    <h1 class="about-team-header">Our Team</h1>


    @foreach ($teams as $team)
        <a href="{{ route('home.team_show.detail', ['id' => $team->id]) }}" class="about-person">
            
            <div class="image-about">
                <img src="{{ asset($team->image) }}" alt="{{ $team->name }}" >
            </div>
            <h3>{{ $team->name }}</h3>
            <p>{{ $team->as_work }}</p>
        </a>
        
    @endforeach
</div>


