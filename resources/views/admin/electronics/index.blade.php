@extends('layouts.dashboard_admin')

@section('tittle-admin', 'Product Electronic')
@include('component.navbar_admin')

@section('main')
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Product Electronic</h1>

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    <a href="{{ route('admin.electronics.create') }}" class="btn btn-primary mb-3">+ Tambah Product Electronic</a>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Product Electronic</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Harga</th>
                            <th>Harga Coret</th>
                            <th>Stok</th>
                            <th>Gambar Utama</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Harga Coret</th>
                        <th>Stok</th>
                        <th>Gambar Utama</th>
                        <th>Aksi</th>
                    </tfoot>
                    <tbody>
                        @foreach ($electronics as $electronic)
                            <tr>
                                <td>{{ $electronic->name }}</td>
                                <td>Rp{{ number_format($electronic->price, 2) }}</td>
                                <td>Rp{{ number_format($electronic->price_coret, 2) }}</td>
                                <td>{{ $electronic->stock }}</td>
                                <td>
                                    @if($electronic->image)
                                        <img src="{{ asset($electronic->image) }}" width="80">
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.electronics.show', $electronic) }}" class="btn btn-primary btn-sm">Detail</a>
                                    <a href="{{ route('admin.electronics.edit', $electronic) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('admin.electronics.destroy', $electronic) }}" method="POST" style="display:inline;" onsubmit="return confirmHapus(event);">
                                        @csrf @method('DELETE')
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