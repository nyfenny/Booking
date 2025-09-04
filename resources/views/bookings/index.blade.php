<!-- resources/views/bookings/index.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Booking</title>
</head>
<body>
    <h1>Daftar Booking</h1>
    
    @if(auth()->user()->role === 'user')
        <a href="{{ route('bookings.create') }}" class="btn btn-primary mb-3">Mulai Pesan</a>
    @endif

    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama User</th>
                <th>Nama Room</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                @if(auth()->user()->role === 'admin')
                    <th>Aksi</th>
                @endif
                
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $booking)
            <tr>
                <td>{{ $booking->id }}</td>
                <td>{{ $booking->user->name }}</td>
                <td>{{ $booking->room->name }}</td>
                <td>{{ $booking->tanggal_mulai }}</td>
                <td>{{ $booking->tanggal_selesai }}</td>
                

                    @if(auth()->user()->role === 'admin')
                    <td>
                        <a href="{{ route('bookings.edit', $booking->id) }}">Edit</a>

                        <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus booking ini?')">Hapus</button>
                        </form>
                    </td>
                    @endif
                
            </tr>
            @endforeach
        </tbody>
    </table>

    <form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">Logout</button>
</form>
</body>
</html>
