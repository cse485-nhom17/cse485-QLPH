<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa thiết bị AV</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <h2>Cập nhật thiết bị: {{ $equipment->name }}</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
        </div>
    @endif

    <form action="{{ route('av_equipment.update', $equipment->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Tên thiết bị:</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $equipment->name) }}">
        </div>
        <div class="mb-3">
            <label>Danh mục thiết bị:</label>
            <select name="category_id" class="form-control">
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $equipment->category_id == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Số Seri (Serial Number):</label>
            <input type="text" name="serial_number" class="form-control" value="{{ old('serial_number', $equipment->serial_number) }}">
        </div>
        <div class="mb-3">
            <label>Trạng thái:</label>
            <select name="status" class="form-control">
                <option value="active" {{ $equipment->status == 'active' ? 'selected' : '' }}>Đang hoạt động</option>
                <option value="maintenance" {{ $equipment->status == 'maintenance' ? 'selected' : '' }}>Đang bảo trì</option>
                <option value="broken" {{ $equipment->status == 'broken' ? 'selected' : '' }}>Hỏng</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="{{ route('av_equipment.index') }}" class="btn btn-secondary">Hủy bỏ</a>
    </form>

</body>
</html>