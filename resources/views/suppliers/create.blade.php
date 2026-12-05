<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Create Supplier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="bg-primary text-white text-center py-5 mb-4">
    <h1 class="fw-bold">Create Supplier</h1>
</div>
<div class="container">
    <form action="{{ route('suppliers.store') }}" method="POST">
        @csrf
        <div class="mb-3"><label>Code</label><input type="text" name="code" class="form-control" required></div>
        <div class="mb-3"><label>Name</label><input type="text" name="name" class="form-control" required></div>
        <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
        <div class="mb-3"><label>Phone</label><input type="text" name="phone" class="form-control" required></div>
        <div class="mb-3"><label>Address</label><textarea name="address" class="form-control" required></textarea></div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>