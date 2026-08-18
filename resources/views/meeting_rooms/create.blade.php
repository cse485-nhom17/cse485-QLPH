<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm phòng họp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <h2>Thêm phòng họp mới</h2>

    <!-- Hiển thị lỗi Validation -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('meeting_rooms.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Tên phòng:</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}">
        </div>
        <div class="mb-3">
            <label>Sức chứa:</label>
            <input type="number" name="capacity" class="form-control" value="{{ old('capacity') }}">
        </div>
        <div class="mb-3">
            <label>Vị trí:</label>
            <input type="text" name="location" class="form-control" value="{{ old('location') }}">
        </div>
        <div class="mb-3">
            <label>Trạng thái:</label>
            <select name="status" class="form-control">
                <option value="available">Sẵn sàng</option>
                <option value="maintenance">Bảo trì</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Lưu lại</button>
        <a href="{{ route('meeting_rooms.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>

</body>
</html>