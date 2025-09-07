@extends('layouts.app')

@section('title', 'Pet')

@section('navbar')
    @include('component.navbar')
@endsection
    
@section('content')
<div class="container mt-5">
    <div class="text-center">
        <img src="{{ asset($team->image) }}" width="150" class="rounded-circle mb-3">
        <h2>{{ $team->name }}</h2>
        <p>{{ $team->as_work }} | Umur: {{ $team->umur }}</p>
        <p>{{ $team->description }}</p>
    </div>

    <hr>

    <h4>Keahlian</h4>
    <ul>
        @foreach ($team->skills as $skill)
            <li>{{ $skill->skill_name }} ({{ $skill->level ?? '-' }})</li>
        @endforeach
    </ul>

    <h4>Pendidikan</h4>
    <ul>
        @foreach ($team->educations as $edu)
            <li>{{ $edu->school_name }} - {{ $edu->degree }} ({{ $edu->year }})</li>
        @endforeach
    </ul>

    <h4>Sertifikat</h4>
    <div class="row">
        @foreach ($team->certificates as $cert)
            <div class="col-md-3 mb-2">
                <img src="{{ asset($cert->image) }}" width="100" class="img-thumbnail">
            </div>
        @endforeach
    </div>
</div>
@endsection
