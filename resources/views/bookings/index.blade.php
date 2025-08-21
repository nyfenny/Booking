<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Booking Ruangan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
            background-color: #f8f8f8;
        }
        h1 {
            color: #333;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px 15px;
            border: 1px solid #ccc;
            text-align: left;
        }
        th {
            background-color: #f0f0f0;
        }
        a.button {
            padding: 6px 12px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        a.button.edit {
            background-color: #2196F3;
        }
        form {
            display: inline;
        }
        form button {
            padding: 6px 12px;
            background-color: #f44336;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .add-button {
            margin-top: 20px;
            display: inline-block;
        }
    </style>
</head>
<body>

    <h1>Daftar Booking Ruangan</h1>

    <a href="{{ route('bookings.create') }}" class="button add-button">+ Tambah Booking</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Pemesan</th>
                <th>Nomor HP</th>
                <th>Nama Ruangan</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                <th>Dibuat Pada</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $booking)
            <tr>
                <td>{{ $booking->id }}</td>
                <td>{{ $booking->nama_pemesan }}</td>
                <td>{{ $booking->nomor_hp }}</td>
                <td>{{ $booking->nama_ruangan }}</td>
                <td>{{ $booking->tanggal_mulai }}</td>
                <td>{{ $booking->tanggal_selesai }}</td>
                <td>{{ $booking->created_at->format('d M Y H:i') }}</td>
                <td>
                    <a href="{{ route('bookings.edit', $booking->id) }}" class="button edit">Edit</a>

                    <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus booking ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
