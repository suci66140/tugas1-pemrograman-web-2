<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Purchase Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="bg-primary text-white text-center py-5 mb-4">
    <h1 class="fw-bold">Detail Purchase Order</h1>
</div>

<div class="container mb-5">
    <div class="card mb-4">
        <div class="card-header bg-dark text-white fw-bold">
            Informasi Purchase Order
        </div>
        <div class="card-body">
            <table class="table table-bordered mb-0">
                <tr>
                    <th width="200">PO Number</th>
                    <td>{{ $purchaseOrder->po_number }}</td>
                </tr>
                <tr>
                    <th>Order Date</th>
                    <td>{{ $purchaseOrder->order_date }}</td>
                </tr>
                <tr>
                    <th>Item Name</th>
                    <td>{{ $purchaseOrder->item_name }}</td>
                </tr>
                <tr>
                    <th>Quantity</th>
                    <td>{{ $purchaseOrder->quantity }}</td>
                </tr>
                <tr>
                    <th>Total Amount</th>
                    <td>Rp {{ number_format($purchaseOrder->total_amount, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>{{ $purchaseOrder->status }}</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Menampilkan Data Relasi dari Tabel Induk (Supplier) -->
    <div class="card mb-4">
        <div class="card-header bg-secondary text-white fw-bold">
            Informasi Supplier (Relasi 1:N)
        </div>
        <div class="card-body">
            <table class="table table-bordered mb-0">
                <tr>
                    <th width="200">Kode Supplier</th>
                    <td>{{ $purchaseOrder->supplier->code }}</td>
                </tr>
                <tr>
                    <th>Nama Supplier</th>
                    <td>{{ $purchaseOrder->supplier->name }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $purchaseOrder->supplier->email }}</td>
                </tr>
                <tr>
                    <th>No. Telepon</th>
                    <td>{{ $purchaseOrder->supplier->phone }}</td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td>{{ $purchaseOrder->supplier->address }}</td>
                </tr>
            </table>
        </div>
    </div>

    <a href="{{ route('purchase-orders.index') }}" class="btn btn-secondary">Kembali</a>
</div>
</body>
</html>