<!DOCTYPE html>
<html lang="vi">
<head><title>Sửa bảo trì</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container mt-4">
    <h2>Cập nhật nhật ký bảo trì</h2>
    @if ($errors->any()) <div class="alert alert-danger"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
    <form action="{{ route('maintenances.update', $maintenance->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3"><label>Chọn thiết bị AV:</label>
            <select name="av_equipment_id" class="form-control">
                @foreach($equipments as $eq) <option value="{{ $eq->id }}" {{ $maintenance->av_equipment_id == $eq->id ? 'selected' : '' }}>{{ $eq->name }} ({{ $eq->code }})</option> @endforeach
            </select>
        </div>
        <div class="mb-3"><label>Mô tả sự cố:</label><textarea name="issue_description" class="form-control" rows="3">{{ old('issue_description', $maintenance->issue_description) }}</textarea></div>
        <div class="mb-3"><label>Ngày bảo trì:</label><input type="date" name="maintenance_date" class="form-control" value="{{ old('maintenance_date', $maintenance->maintenance_date) }}"></div>
        <div class="mb-3"><label>Chi phí sửa chữa:</label><input type="number" name="cost" class="form-control" value="{{ old('cost', $maintenance->cost) }}"></div>
        <div class="mb-3"><label>Trạng thái:</label>
            <select name="status" class="form-control">
                <option value="in_progress" {{ $maintenance->status == 'in_progress' ? 'selected' : '' }}>Đang sửa chữa</option>
                <option value="completed" {{ $maintenance->status == 'completed' ? 'selected' : '' }}>Đã hoàn thành</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="{{ route('maintenances.index') }}" class="btn btn-secondary">Hủy</a>
    </form>
</body>
</html>