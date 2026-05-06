<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Sensor</title>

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
        <div class="d-flex justify-content-between mb-3">
            <h3>Data Sensor</h3>
            <a href="/sensor/create" class="btn btn-primary">Tambah Data Sensor</a>
        </div>

        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>Nama Sensor</th>
                    <th>Data</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <body>
                @forelse ($sensors as $sensor)
                    <tr>
                        <td>{{ $sensor->name }}</td>
                        <td>{{ $sensor->value }}</td>

                        <td>
                            <a href="/sensor/{{ $sensor->id }}/edit" class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="/sensor/{{ $sensor->id }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin mau hapus data?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            Belum ada data sensor
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>

</html>
