<!DOCTYPE html>
<html lang="vi">
<head>
    <title>Thêm danh mục</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2>Thêm danh mục mới</h2>
    @if ($errors->any()) <div class="alert alert-danger"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
    <form action="{{ route('av_categories.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Tên danh mục:</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}">
        </div>

        <!-- Ô nhập Mô tả vừa được thêm vào -->
        <div class="mb-3">
            <label>Mô tả:</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Lưu lại</button>
        <a href="{{ route('av_categories.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>
</body>
</html>