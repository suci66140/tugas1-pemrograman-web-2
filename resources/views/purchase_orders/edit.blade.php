<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Purchase Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="bg-primary text-white text-center py-5 mb-4">
    <h1 class="fw-bold">Edit Purchase Order</h1>
</div>

<div class="container mb-5">
    <form action="{{ route('purchase-orders.update', $purchaseOrder->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Dropdown Supplier dengan opsi lama otomatis terpilih (selected) -->
        <div class="mb-3">
            <label class="form-label">Supplier</label>
            <select name="supplier_id" class="form-select" required>
                <option value="">-- Pilih Supplier --</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" {{ $purchaseOrder->supplier_id == $supplier->id ? 'selected' : '' }}>
                        {{ $supplier->code }} - {{ $supplier->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">PO Number</label>
            <input type="text" name="po_number" class="form-control" value="{{ $purchaseOrder->po_number }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Order Date</label>
            <input type="date" name="order_date" class="form-control" value="{{ $purchaseOrder->order_date }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Item Name</label>
            <input type="text" name="item_name" class="form-control" value="{{ $purchaseOrder->item_name }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity" class="form-control" min="1" value="{{ $purchaseOrder->quantity }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Total Amount</label>
            <input type="number" name="total_amount" class="form-control" min="0" value="{{ $purchaseOrder->total_amount }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
                <option value="Pending" {{ $purchaseOrder->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Approved" {{ $purchaseOrder->status == 'Approved' ? 'selected' : '' }}>Approved</option>
                <option value="Completed" {{ $purchaseOrder->status == 'Completed' ? 'selected' : '' }}>Completed</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('purchase-orders.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>