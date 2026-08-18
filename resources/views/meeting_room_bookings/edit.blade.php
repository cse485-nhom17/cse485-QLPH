<!DOCTYPE html>
<html lang="vi">
<head><title>Sửa lịch đặt</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container mt-4">
    <h2>Cập nhật lịch đặt phòng</h2>
    @if ($errors->any()) <div class="alert alert-danger"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
    <form action="{{ route('meeting_room_bookings.update', $booking->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3"><label>Tên người đặt:</label><input type="text" name="requester_name" class="form-control" value="{{ old('requester_name', $booking->requester_name) }}"></div>
        <div class="mb-3"><label>Phòng họp:</label>
            <select name="meeting_room_id" class="form-control">
                @foreach($rooms as $r) <option value="{{ $r->id }}" {{ $booking->meeting_room_id == $r->id ? 'selected' : '' }}>{{ $r->name }}</option> @endforeach
            </select>
        </div>
        <div class="mb-3"><label>Tiêu đề cuộc họp:</label><input type="text" name="title" class="form-control" value="{{ old('title', $booking->title) }}"></div>
        <div class="mb-3"><label>Thời gian bắt đầu:</label><input type="datetime-local" name="start_time" class="form-control" value="{{ old('start_time', $booking->start_time) }}"></div>
        <div class="mb-3"><label>Thời gian kết thúc:</label><input type="datetime-local" name="end_time" class="form-control" value="{{ old('end_time', $booking->end_time) }}"></div>
        <div class="mb-3"><label>Trạng thái:</label>
            <select name="status" class="form-control">
                <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Chờ duyệt</option>
                <option value="approved" {{ $booking->status == 'approved' ? 'selected' : '' }}>Đã duyệt</option>
                <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="{{ route('meeting_room_bookings.index') }}" class="btn btn-secondary">Hủy</a>
    </form>
</body>
</html>