<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Lapangan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">Edit Data Lapangan</h2>

    <a href="{{ route('datalapangan.index') }}" class="btn btn-secondary mb-3">← Kembali</a>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('datalapangan.update', $data->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Lapangan</label>
            <input type="text" name="nama_lapangan" class="form-control"
                   value="{{ old('nama_lapangan', $data->nama_lapangan) }}" required>
        </div>

        <div class="mb-3">
            <label>Harga Lapangan</label>
            <input type="number" name="harga_lapangan" class="form-control"
                   value="{{ old('harga_lapangan', $data->harga_lapangan) }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>

</body>
</html>
