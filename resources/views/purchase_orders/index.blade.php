<x-app>
    <x-slot:title>{{ $title ?? 'Purchase Order' }}</x-slot:title>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <a href="{{ route('purchase-orders.create') }}" class="btn btn-primary mb-3">Create Purchase Order</a>

    <div class="table-responsive">
        <table id="dataTable" class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>po_number</th>
                    <th>supplier</th>
                    <th>order_date</th>
                    <th>item_name</th>
                    <th>quantity</th>
                    <th>total_amount</th>
                    <th>status</th>
                    <th style="width: 190px;">action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($purchaseOrders as $index => $po)
                    <tr>
                        <td class="fw-bold">{{ $index + 1 }}</td>
                        <td>{{ $po->po_number }}</td>
                        <td>{{ $po->supplier->name }}</td>
                        <td>{{ $po->order_date }}</td>
                        <td>{{ $po->item_name }}</td>
                        <td>{{ $po->quantity }}</td>
                        <td>Rp {{ number_format($po->total_amount, 0, ',', '.') }}</td>
                        <td>{{ $po->status }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('purchase-orders.show', $po->id) }}" class="btn btn-info text-white btn-sm px-2">Show</a>
                                <a href="{{ route('purchase-orders.edit', $po->id) }}" class="btn btn-warning text-white btn-sm px-2">Edit</a>
                                <form action="{{ route('purchase-orders.destroy', $po->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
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