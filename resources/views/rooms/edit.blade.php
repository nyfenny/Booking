<!DOCTYPE html>
<html>
<head>
    <title>Edit Room</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Edit Room</h1>
        <a href="{{ route('rooms.index') }}" class="btn btn-secondary mb-3">Back to Rooms</a>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('rooms.update', $room) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Room Name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $room->name) }}" required>
            </div>
            <div class="mb-3">
                <label for="capacity" class="form-label">Capacity</label>
                <input type="number" class="form-control" id="capacity" name="capacity" value="{{ old('capacity', $room->capacity) }}" required>
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Price per Night (Rp)</label>
                <input type="number" step="0.01" class="form-control" id="price" name="price" value="{{ old('price', $room->price) }}" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description">{{ old('description', $room->description) }}</textarea>
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">Room Image</label>
                <input type="file" class="form-control" id="image" name="image">
                @if ($room->image)
                    <p>Current Image: <img src="{{ Storage::url($room->image) }}" alt="{{ $room->name }}" width="100"></p>
                @endif
            </div>
            <button type="submit" class="btn btn-primary">Update Room</button>
        </form>
    </div>
</body>
</html>