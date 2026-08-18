<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm thiết bị AV</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <h2>Thêm thiết bị mới</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
        </div>
    @endif

    <form action="{{ route('av_equipment.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Tên thiết bị:</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}">
        </div>

        <!-- Ô nhập Mã thiết bị (Code) vừa được thêm vào -->
        <div class="mb-3">
            <label>Mã thiết bị (Code):</label>
            <input type="text" name="code" class="form-control" value="{{ old('code') }}">
        </div>

        <div class="mb-3">
            <label>Danh mục thiết bị:</label>
            <select name="category_id" class="form-control">
                <option value="">-- Chọn danh mục --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Số Seri (Serial Number):</label>
            <input type="text" name="serial_number" class="form-control" value="{{ old('serial_number') }}">
        </div>
        <div class="mb-3">
            <label>Trạng thái:</label>
            <select name="status" class="form-control">
                <option value="active">Đang hoạt động</option>
                <option value="maintenance">Đang bảo trì</option>
                <option value="broken">Hỏng</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Lưu lại</button>
        <a href="{{ route('av_equipment.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>

</body>
</html>