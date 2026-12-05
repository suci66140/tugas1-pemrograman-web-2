<x-app>
    <x-slot:title>{{ $title ?? 'Supplier' }}</x-slot:title>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <a href="{{ route('suppliers.create') }}" class="btn btn-primary mb-3">Create Supplier</a>

    <div class="table-responsive">
        <table id="dataTable" class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>code</th>
                    <th>name</th>
                    <th>email</th>
                    <th>phone</th>
                    <th>address</th>
                    <th style="width: 190px;">action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($suppliers as $index => $supplier)
                    <tr>
                        <td class="fw-bold">{{ $index + 1 }}</td>
                        <td>{{ $supplier->code }}</td>
                        <td>{{ $supplier->name }}</td>
                        <td>{{ $supplier->email }}</td>
                        <td>{{ $supplier->phone }}</td>
                        <td>{{ $supplier->address }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('suppliers.show', $supplier->id) }}" class="btn btn-info text-white btn-sm px-2">Show</a>
                                <a href="{{ route('suppliers.edit', $supplier->id) }}" class="btn btn-warning text-white btn-sm px-2">Edit</a>
                                <form action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm px-2">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#dataTable').DataTable();
        });
    </script>
</x-app>