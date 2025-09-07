@extends('layouts.dashboard_admin')

@section('tittle-admin', 'Product Fruit')

@include('component.navbar_admin')

@section('main')

<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Product Buah</h1>

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    <!-- Tombol Tambah -->
    <a href="{{ route('admin.fruits.create') }}" class="btn btn-primary mb-3">+ Tambah Product Buah</a>

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Product Buah</h6>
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
                    @foreach ($fruits as $fruit)
                        <tr>
                            <td>{{ $fruit->name }}</td>
                            <td>Rp{{ number_format($fruit->price, 2) }}</td>
                            <td>Rp{{ number_format($fruit->price_coret, 2) }}</td>
                            <td>{{ $fruit->stock }}</td>
                            <td>
                                @if($fruit->image)
                                    <img src="{{ asset($fruit->image) }}" width="80">
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.fruits.show', $fruit) }}" class="btn btn-primary btn-sm">Detail</a>
                                <a href="{{ route('admin.fruits.edit', $fruit) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('admin.fruits.destroy', $fruit) }}" method="POST" style="display:inline;" onsubmit="return confirmHapus(event);">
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

{{-- SweetAlert2 --}}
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
