@extends('layouts.dashboard_admin')

@section('tittle-admin', 'Edit Anggota')

@include('component.navbar_admin')

@section('main')
<div class="container">
    <h2>Edit Data Tim: {{ $team->name }}</h2>

    <form action="{{ route('admin.teams.update', $team->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" value="{{ $team->name }}" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $team->email }}">
        </div>

        <div class="mb-3">
            <label>Posisi / Jabatan</label>
            <input type="text" name="as_work" class="form-control" value="{{ $team->as_work }}" required>
        </div>

        <div class="mb-3">
            <label>Umur</label>
            <input type="number" name="umur" class="form-control" value="{{ $team->umur }}">
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control" rows="3">{{ $team->description }}</textarea>
        </div>

        <div class="mb-3">
            <label>Foto Utama (Opsional)</label><br>
            <img src="{{ asset($team->image) }}" width="100" class="mb-2"><br>
            <input type="file" name="image" class="form-control">
        </div>

        <hr>

        <h5>Skill (tidak bisa diedit di sini – silakan buat halaman khusus kalau perlu)</h5>
        <ul>
            @foreach ($team->skills as $skill)
                <li>{{ $skill->skill_name }} ({{ $skill->level ?? '-' }})</li>
            @endforeach
        </ul>

        <h5>Pendidikan (tidak bisa diedit di sini)</h5>
        <ul>
            @foreach ($team->educations as $edu)
                <li>{{ $edu->school_name }} - {{ $edu->degree }} ({{ $edu->year }})</li>
            @endforeach
        </ul>

        <h5>Sertifikat:</h5>
        <div class="row">
            @foreach ($team->certificates as $cert)
                <div class="col-md-3 mb-2">
                    <img src="{{ asset($cert->image) }}" width="150" class="img-thumbnail">
                    {{-- Optional: tombol hapus jika perlu --}}
                </div>
            @endforeach
        </div>

        <div class="mb-3">
            <label>Upload Sertifikat Baru (Opsional)</label>
            <input type="file" name="certificates[]" multiple class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.teams.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
