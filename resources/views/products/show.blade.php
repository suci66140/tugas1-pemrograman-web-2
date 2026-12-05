<x-app>
    <x-slot:title>{{ $title ?? 'Detail Product' }}</x-slot:title>

    <div class="card mb-4">
        <div class="card-header bg-primary text-white fw-bold">
            Detail Product
        </div>
        <div class="card-body">
            <table class="table table-bordered mb-0">
                <tr>
                    <th width="200">Name</th>
                    <td>{{ $product->name }}</td>
                </tr>
                <tr>
                    <th>Code</th>
                    <td>{{ $product->code }}</td>
                </tr>
                <tr>
                    <th>Price</th>
                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Stock</th>
                    <td>{{ $product->stock }}</td>
                </tr>
                <tr>
                    <th>Category</th>
                    <td>{{ $product->category }}</td>
                </tr>
            </table>
        </div>
    </div>

    <a href="{{ route('products.index') }}" class="btn btn-warning text-white">Back</a>
</x-app>