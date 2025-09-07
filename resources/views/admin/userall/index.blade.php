@extends('layouts.dashboard_admin')

@section('tittle-admin', 'Data Semua User')

@section('main')
@include('component.navbar_admin')

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Data User (Admin & Customer)</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar User</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </tfoot>
                    <tbody>
                        @foreach ($admins as $admin)
                            <tr>
                                <td>{{ $admin->name }}</td>
                                <td>{{ $admin->email }}</td>
                                <td>{{ $admin->role}} </td>
                                <td>
                                    <a href="{{ route('admin.userall.editAdmin', $admin->id) }}" class="btn btn-warning ">Edit</a>
                                    <form action="{{ route('admin.userall.destroyAdmin', $admin->id) }}" method="POST" class="d-inline" onsubmit="return confirmHapus(event);">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger ">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach

                        @foreach ($customers as $customer)
                            <tr>
                                <td>{{ $customer->name }}</td>
                                <td>{{ $customer->email }}</td>
                                <td>{{ $customer->role }}</td>
                                <td>
                                    <a href="{{ route('admin.userall.editCustomer', $customer->id) }}" class="btn btn-warning ">Edit</a>
                                    <form action="{{ route('admin.userall.destroyCustomer', $customer->id) }}" method="POST" class="d-inline" onsubmit="return confirmHapus(event);"  >
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger ">Delete</button>
                                    </form>
                                    <form action="{{ route('admin.userall.upgradeRole', $customer->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-primary">Upgrade to Admin</button>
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
