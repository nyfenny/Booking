<h2>Selamat datang, {{ Auth::user()->name }}</h2>

@if(Auth::user()->role === 'admin')
    <p>Anda login sebagai <b>Admin</b>. Bisa kelola Booking.</p>
    <a href="{{ route('bookings.index') }}">Kelola Booking</a>
@else
    <p>Anda login sebagai <b>User</b>. Hanya bisa lihat Booking.</p>
    <a href="{{ route('bookings.index') }}">Lihat Booking</a>
@endif

<br><br>
<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">Logout</button>
</form>
