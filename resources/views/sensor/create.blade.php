 <!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Sensor</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="/sensor/create">Sensor</a>
            <a class="nav-link" href="/sensor">Home</a>
        </div>
    </nav>

    <div class="container pt-5">
        <h3 class="mb-4">Tambah Data Sensor</h3>

        {{-- ERROR VALIDASI --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/sensor') }}" method="POST"> 
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Sensor</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                    placeholder="Nama Sensor" required>
            </div> 

            <div class="mb-3">
                <label class="form-label">Data</label>
                <input type="number" name="value" class="form-control" value="{{ old('value') }}"
                    placeholder="Angka sensor" required>
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
            <a href="/sensor" class="btn btn-secondary">Batal</a>
        </form>
    </div>

</body>

</html>
