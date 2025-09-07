@extends('layouts.dashboard_admin')

@section('tittle-admin', 'Support Customer')

@section('main')
@include('component.navbar_admin')

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Data Support Pesan Customer</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Support Pesan Customer</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                @if($messages->count())
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Message</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>No</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Message</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </tfoot>
                        <tbody>
                            @foreach($messages as $index => $message)
                            <tr>
                                <td>{{ $index + $messages->firstItem() }}</td>
                                <td>{{ $message->name }}</td>
                                <td>{{ $message->email }}</td>
                                <td>{{ $message->phone }}</td>
                                <td>{{ $message->message }}</td>
                                <td>{{ $message->created_at->timezone('Asia/Jakarta')->format('d-m-Y H:i:s') }}</td>
                                <td>
                                    <form action="{{ route('admin.messages.destroy', $message->id) }}" method="POST" onsubmit="return confirmHapus(event);">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <!-- ✅ Pagination (rapi dan di luar table) -->
                    <div class="d-flex justify-content-center mt-3">
                        {{ $messages->links('pagination::bootstrap-4') }}
                    </div>
                @else
                    <p class="text-center">No messages yet.</p>
                @endif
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

