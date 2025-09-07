@extends('layouts.dashboard_admin')

@section('tittle-admin', 'Teams')

@include('component.navbar_admin')

@section('main')
<div class="container">
    <h1 class="h3 mb-4 text-gray-800">Daftar Tim</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.teams.create') }}" class="btn btn-primary mb-3">+ Tambah Tim</a>

    <div class="card shadow">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped" id="dataTable">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Posisi</th>
                        <th>Umur</th>
                        <th>Deskripsi</th>
                        <th>Skill</th>
                        <th>Pendidikan</th>
                        <th>Gambar</th>
                        <th>Gambar Piagam</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tfoot>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Posisi</th>
                    <th>Umur</th>
                    <th>Deskripsi</th>
                    <th>Skill</th>
                    <th>Pendidikan</th>
                    <th>Gambar</th>
                    <th>Gambar Piagam</th>
                    <th>Aksi</th>

                </tfoot>
                <tbody>
                    @foreach ($teams as $team)
                        <tr>
                            <td>{{ $team->name }}</td>
                            <td>{{ $team->email }}</td>
                            <td>{{ $team->as_work }}</td>
                            <td>{{ $team->umur }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($team->description, 50) }}</td>

                            {{-- Keahlian --}}
                            <td>
                                <ul>
                                    @foreach ($team->skills as $skill)
                                        <li>{{ $skill->skill_name }} ({{ $skill->level ?? '-' }})</li>
                                    @endforeach
                                </ul>
                            </td>

                            {{-- Pendidikan --}}
                            <td>
                                <ul>
                                    @foreach ($team->educations as $edu)
                                        <li>{{ $edu->school_name }} - {{ $edu->degree }} ({{ $edu->year }})</li>
                                    @endforeach
                                </ul>
                            </td>

                            {{-- Gambar --}}
                            <td>
                                @if($team->image)
                                    <img src="{{ asset($team->image) }}" width="70" height="70" style="object-fit: cover;">
                                @else
                                    <span class="text-muted">Tidak ada</span>
                                @endif
                            </td>

                            
                            <td>
                                @foreach ($team->certificates as $cert)
                                    <img src="{{ asset($cert->image) }}" width="60" class="img-thumbnail mb-1">
                                @endforeach
                            </td>


                            

                            {{-- Aksi --}}
                            <td>
                                <a href="{{ route('admin.teams.show', $team->id) }}" class="btn btn-info btn-sm">Detail</a>
                                <a href="{{ route('admin.teams.edit', $team->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('admin.teams.destroy', $team->id) }}" method="POST" class="d-inline" onsubmit="return confirmHapus(event);">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script>
    function confirmHapus(event) {
        event.preventDefault();

        Swal.fire({
            title: 'Yakin Hapus Data?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                event.target.submit();
            }
        });
    }
</script>

