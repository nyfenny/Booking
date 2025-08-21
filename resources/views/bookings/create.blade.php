<!-- resources/views/bookings/create.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Form Booking</title>
</head>
<body>
    <h1>Form Booking</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <ul style="color:red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('bookings.store') }}" method="POST">
        @csrf

        <label>Nama Pemesan:</label><br>
        <input type="text" name="nama_pemesan"><br><br>

        <label>Nomor HP:</label><br>
        <input type="text" name="nomor_hp"><br><br>

        <label>Nama Ruangan:</label><br>
        <input type="text" name="nama_ruangan"><br><br>

        <label>Tanggal Mulai:</label><br>
        <input type="date" name="tanggal_mulai"><br><br>

        <label>Tanggal Selesai:</label><br>
        <input type="date" name="tanggal_selesai"><br><br>

        <button type="submit">Kirim</button>
    </form>

    <br>
    <a href="{{ route('bookings.index') }}">Lihat Daftar Booking</a>
</body>
</html>
