<!-- resources/views/bookings/edit.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Edit Booking</title>
</head>
<body>
    <h1>Edit Booking</h1>
    <form action="{{ route('bookings.update', $booking->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Nama Pemesan:</label>
        <input type="text" name="nama_pemesan" value="{{ $booking->nama_pemesan }}"><br>

        <label>Nomor HP:</label>
        <input type="text" name="nomor_hp" value="{{ $booking->nomor_hp }}"><br>

        <label>Nama Ruangan:</label>
        <input type="text" name="nama_ruangan" value="{{ $booking->nama_ruangan }}"><br>

        <label>Tanggal Mulai:</label>
        <input type="date" name="tanggal_mulai" value="{{ $booking->tanggal_mulai }}"><br>

        <label>Tanggal Selesai:</label>
        <input type="date" name="tanggal_selesai" value="{{ $booking->tanggal_selesai }}"><br>

        <button type="submit">Update</button>
    </form>
</body>
</html>
