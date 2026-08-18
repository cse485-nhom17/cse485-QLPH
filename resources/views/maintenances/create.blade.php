<!DOCTYPE html>
<html lang="vi">
<head><title>Thêm bảo trì</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container mt-4">
    <h2>Thêm nhật ký bảo trì mới</h2>
    @if ($errors->any()) <div class="alert alert-danger"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
    <form action="{{ route('maintenances.store') }}" method="POST">
        @csrf
        <div class="mb-3"><label>Chọn thiết bị AV:</label>
            <select name="av_equipment_id" class="form-control">
                <option value="">-- Chọn thiết bị --</option>
                @foreach($equipments as $eq) <option value="{{ $eq->id }}">{{ $eq->name }} ({{ $eq->code }})</option> @endforeach
            </select>
        </div>
        <div class="mb-3"><label>Mô tả sự cố:</label><textarea name="issue_description" class="form-control" rows="3">{{ old('issue_description') }}</textarea></div>
        <div class="mb-3"><label>Ngày bảo trì:</label><input type="date" name="maintenance_date" class="form-control" value="{{ old('maintenance_date') }}"></div>
        <div class="mb-3"><label>Chi phí sửa chữa:</label><input type="number" name="cost" class="form-control" value="{{ old('cost', 0) }}"></div>
        <div class="mb-3"><label>Trạng thái:</label>
            <select name="status" class="form-control">
                <option value="in_progress">Đang sửa chữa</option>
                <option value="completed">Đã hoàn thành</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Lưu lại</button>
        <a href="{{ route('maintenances.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>
</body>
</html>