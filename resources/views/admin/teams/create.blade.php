@extends('layouts.dashboard_admin')

@section('tittle-admin', 'Tambah Anggota')

@include('component.navbar_admin')

@section('main')
<div class="container">



    <h1 class="h3 mb-2 text-gray-800">Tambah Anggota Baru</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Error:</strong>
                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
    

    <form action="{{ route('admin.teams.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="name">Nama</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="email">Email</label>
            <input type="email" name="email" class="form-control">
        </div>

        <div class="mb-3">
            <label for="as_work">Posisi / Pekerjaan</label>
            <input type="text" name="as_work" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="description">Deskripsi</label>
            <textarea name="description" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-3">
            <label for="umur">Umur</label>
            <input type="number" name="umur" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="image">Foto Utama</label>
            <input type="file" name="image" class="form-control" required>
        </div>

        <hr>

        <h5>Keahlian</h5>
        <div id="skills">
            <div class="row mb-2">
                <div class="col">
                    <input type="text" name="skills[0][name]" class="form-control" placeholder="Skill">
                </div>
                <div class="col">
                    <input type="text" name="skills[0][level]" class="form-control" placeholder="Level (Beginner, Expert)">
                </div>
            </div>
        </div>
        <button type="button" onclick="addSkill()">+ Tambah Skill</button>

        <hr>

        <h5>Riwayat Pendidikan</h5>
        <div id="educations">
            <div class="row mb-2">
                <div class="col">
                    <input type="text" name="educations[0][school]" class="form-control" placeholder="Sekolah / Kampus">
                </div>
                <div class="col">
                    <input type="text" name="educations[0][degree]" class="form-control" placeholder="Gelar (SMA, S1)">
                </div>
                <div class="col">
                    <input type="text" name="educations[0][year]" class="form-control" placeholder="Tahun">
                </div>
            </div>
        </div>
        <button type="button" onclick="addEducation()">+ Tambah Pendidikan</button>

        <hr>

        <div class="mb-3">
            <label for="image[]">Piagam / Sertifikat (bisa banyak)</label>
            <input type="file" name="images[]" class="form-control" multiple>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>

<script>
    let skillIndex = 1;
    function addSkill() {
        const container = document.getElementById('skills');
        const row = document.createElement('div');
        row.className = 'row mb-2';
        row.innerHTML = `
            <div class="col">
                <input type="text" name="skills[${skillIndex}][name]" class="form-control" placeholder="Skill">
            </div>
            <div class="col">
                <input type="text" name="skills[${skillIndex}][level]" class="form-control" placeholder="Level">
            </div>`;
        container.appendChild(row);
        skillIndex++;
    }

    let eduIndex = 1;
    function addEducation() {
        const container = document.getElementById('educations');
        const row = document.createElement('div');
        row.className = 'row mb-2';
        row.innerHTML = `
            <div class="col">
                <input type="text" name="educations[${eduIndex}][school]" class="form-control" placeholder="Sekolah / Kampus">
            </div>
            <div class="col">
                <input type="text" name="educations[${eduIndex}][degree]" class="form-control" placeholder="Gelar">
            </div>
            <div class="col">
                <input type="text" name="educations[${eduIndex}][year]" class="form-control" placeholder="Tahun">
            </div>`;
        container.appendChild(row);
        eduIndex++;
    }
</script>
@endsection
