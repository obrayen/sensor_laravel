<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Device Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="container mx-auto p-6">

    <h1 class="text-3xl font-bold mb-6">📡 Device MQTT Manager</h1>

    <!-- FORM TAMBAH -->
    <div class="bg-white p-4 rounded shadow mb-6">
        <h2 class="text-xl font-semibold mb-3">Tambah Device</h2>

        <form action="/device" method="POST" class="flex gap-3">
            @csrf
            <input type="number" name="serial_number" placeholder="Serial Number"
                class="border p-2 rounded w-1/3" required>

            <input type="text" name="topic" placeholder="MQTT Topic"
                class="border p-2 rounded w-1/3" required>

            <button class="bg-blue-500 text-white px-4 py-2 rounded">
                Tambah
            </button>
        </form>
    </div>

    <!-- TABLE -->
    <div class="bg-white rounded shadow overflow-hidden">
        <table class="min-w-full text-sm">

            <thead class="bg-gray-200">
                <tr>
                    <th class="p-3">No</th>
                    <th class="p-3">Serial</th>
                    <th class="p-3">Topic</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($devices as $index => $device)
                <tr class="border-t">

                    <td class="p-3">{{ $index + 1 }}</td>

                    <!-- FORM EDIT -->
                    <form action="/device/{{ $device->id }}" method="POST">
                        @csrf
                        @method('PUT')

                        <td class="p-3">
                            <input type="number" name="serial_number"
                                value="{{ $device->serial_number }}"
                                class="border p-1 rounded w-full">
                        </td>

                        <td class="p-3">
                            <input type="text" name="topic"
                                value="{{ $device->topic }}"
                                class="border p-1 rounded w-full">
                        </td>

                        <td class="p-3 flex gap-2">

                            <button class="bg-yellow-500 text-white px-3 py-1 rounded">
                                Update
                            </button>
                    </form>

                            <!-- DELETE -->
                            <form action="/device/{{ $device->id }}" method="POST"
                                  onsubmit="return confirm('Yakin mau hapus?')">
                                @csrf
                                @method('DELETE')

                                <button class="bg-red-500 text-white px-3 py-1 rounded">
                                    Hapus
                                </button>
                            </form>

                        </td>

                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center p-5 text-gray-400">
                        🚫 Belum ada device
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

</body>
</html>