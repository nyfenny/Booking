<form action="{{ route('bookings.store') }}" method="POST">
    @csrf

    <div class="form-group">
        <label>Nama Pemesan</label>
        <input type="text" name="nama_pemesan" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Nomor HP</label>
        <input type="text" name="nomor_hp" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Pilih Ruangan</label>
        <select name="room_id" class="form-control" required>
        <option value="">-- Pilih Ruangan --</option>
        @foreach($rooms as $room)
            <option value="{{ $room->id }}">{{ $room->name }}</option>
        @endforeach
    </select>
    </div>

    <div class="form-group">
        <label>Tanggal Mulai</label>
        <input type="date" name="tanggal_mulai" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Tanggal Selesai</label>
        <input type="date" name="tanggal_selesai" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
