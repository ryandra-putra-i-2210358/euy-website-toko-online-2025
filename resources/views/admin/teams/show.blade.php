@extends('layouts.dashboard_admin')

@section('tittle-admin', 'Detail Tim')

@include('component.navbar_admin')

@section('main')
<div class="container">
    <h2>Detail Tim: {{ $team->name }}</h2>

    <div class="row">
        <div class="col-md-4">
            <img src="{{ asset($team->image) }}" class="img-fluid rounded" alt="{{ $team->name }}">
        </div>
        <div class="col-md-8">
            <p><strong>Nama:</strong> {{ $team->name }}</p>
            <p><strong>Email:</strong> {{ $team->email }}</p>
            <p><strong>Posisi:</strong> {{ $team->as_work }}</p>
            <p><strong>Umur:</strong> {{ $team->umur }} tahun</p>
            <p><strong>Deskripsi:</strong><br> {{ $team->description }}</p>

            <h5>Keahlian:</h5>
            <ul>
                @foreach ($team->skills as $skill)
                    <li>{{ $skill->skill_name }} ({{ $skill->level ?? '-' }})</li>
                @endforeach
            </ul>

            <h5>Riwayat Pendidikan:</h5>
            <ul>
                @foreach ($team->educations as $edu)
                    <li>{{ $edu->school_name }} - {{ $edu->degree }} ({{ $edu->year }})</li>
                @endforeach
            </ul>

            <h5>Sertifikat:</h5>
            <div class="row">
                @foreach ($team->certificates as $cert)
                    <div class="col-md-4 mb-3">
                        <img src="{{ asset($cert->image) }}" class="img-thumbnail" width="200">
                    </div>
                @endforeach
            </div>

            <a href="{{ route('admin.teams.edit', $team->id) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('admin.teams.index') }}" class="btn btn-secondary">← Kembali ke daftar buah</a>
        </div>
    </div>
</div>
@endsection
