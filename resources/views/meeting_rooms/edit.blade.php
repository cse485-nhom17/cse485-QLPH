<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa thông tin phòng họp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <h2>Cập nhật phòng họp: {{ $room->name }}</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Chú ý form action trỏ đến route update và truyền id của phòng -->
    <form action="{{ route('meeting_rooms.update', $room->id) }}" method="POST">
        @csrf
        <!-- Bắt buộc phải có @method('PUT') để Laravel hiểu đây là hành động cập nhật -->
        @method('PUT') 

        <div class="mb-3">
            <label>Tên phòng:</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $room->name) }}">
        </div>
        <div class="mb-3">
            <label>Sức chứa:</label>
            <input type="number" name="capacity" class="form-control" value="{{ old('capacity', $room->capacity) }}">
        </div>
        <div class="mb-3">
            <label>Vị trí:</label>
            <input type="text" name="location" class="form-control" value="{{ old('location', $room->location) }}">
        </div>
        <div class="mb-3">
            <label>Trạng thái:</label>
            <select name="status" class="form-control">
                <option value="available" {{ $room->status == 'available' ? 'selected' : '' }}>Sẵn sàng</option>
                <option value="maintenance" {{ $room->status == 'maintenance' ? 'selected' : '' }}>Bảo trì</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="{{ route('meeting_rooms.index') }}" class="btn btn-secondary">Hủy bỏ</a>
    </form>

</body>
</html>