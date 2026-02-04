<!DOCTYPE html>
<html>
<head>
    <title>Edit Sensor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container pt-5">
    <h3>Edit Sensor</h3>

    <form action="/sensor/{{ $sensor->id }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Sensor</label>
            <input type="text" name="name" class="form-control" value="{{ $sensor->name }}">
        </div>

        <div class="mb-3">
            <label>Data</label>
            <input type="number" name="value" class="form-control" value="{{ $sensor->value }}">
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="/sensor" class="btn btn-secondary">Kembali</a>
    </form>

</div>

</body>
</html>
