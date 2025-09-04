<form action="{{ route('bookings.update', $booking->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nama Pemesan:</label>
    <input type="text" name="nama_pemesan" value="{{ $booking->nama_pemesan }}" required>

    <label>Nomor HP:</label>
    <input type="text" name="nomor_hp" value="{{ $booking->nomor_hp }}" required>

    <label>User:</label>
    <select name="user_id" required>
        @foreach($users as $user)
            <option value="{{ $user->id }}" {{ $booking->user_id == $user->id ? 'selected' : '' }}>
                {{ $user->name }}
            </option>
        @endforeach
    </select>

    <label>Room:</label>
    <select name="room_id" required>
        @foreach($rooms as $room)
            <option value="{{ $room->id }}" {{ $booking->room_id == $room->id ? 'selected' : '' }}>
                {{ $room->name }}
            </option>
        @endforeach
    </select>

    <label>Tanggal Mulai:</label>
    <input type="date" name="tanggal_mulai" value="{{ $booking->tanggal_mulai }}" required>

    <label>Tanggal Selesai:</label>
    <input type="date" name="tanggal_selesai" value="{{ $booking->tanggal_selesai }}" required>

    <button type="submit">Update</button>
</form>
