@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Suppliers</h3>

        <a href="{{ route('suppliers.create') }}" class="btn btn-primary my-3">Add New</a>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @if($suppliers->isEmpty())
                <tr>
                    <td colspan="4" class="text-center">Suppliers is Empty</td>
                </tr>
                @endif

                @foreach ($suppliers as $item )
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->address }}</td>
                        <td>
                            <a href="{{ route('suppliers.show', $item->id) }}" class="btn btn-sm btn-secondary">Show</a>
                            <a href="{{ route('suppliers.edit', $item->id) }}" class="btn btn-sm btn-primary">Edit</a>
                            <a href="javascript:;" onclick="handleDelete('{{ $item->id }}')" class="btn btn-sm btn-danger">Hapus</a>
                        </td>
                    </tr>
                @endforeach

            </tbody>
        </table>
    </div>
    <form action="" id="form-delete" method="POST">
        @csrf
        @method('DELETE')
    </form>
@endsection

@push('scripts')
     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
     <script type="text/javascript">
        function handleDelete(id){
            swal.fire({
                title: "Apakah kamu yakin?",
                text: "Data yang dihapus tidak bisa dikembalikan.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#dc3545",
                cancelButtonColor: "#343a40",
                confirmButtonText: "Ya, Hapus!",
                cancelButtonText: "Batal",
                }).then((result) => {
                if (result.isConfirmed) {
                    var form = document.getElementById('form-delete');
                    form.setAttribute('action', '/suppliers/' + id);
                    form.submit();
                }
                });
        }
    </script>
 @endpush
