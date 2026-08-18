@extends('layouts.app')

@section('content')
<div class="main-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark m-0">
            <i class="fa-solid fa-calendar-check text-primary me-2"></i> Danh sách Lịch đặt phòng họp
        </h3>
        <div>
            <a href="{{ route('meeting_rooms.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fa-solid fa-door-open me-1"></i> Quản lý Phòng họp
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="mb-3">
        <a href="{{ route('meeting_room_bookings.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus me-1"></i> Tạo lịch đặt mới
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Người đặt</th>
                    <th>Phòng họp</th>
                    <th>Tiêu đề cuộc họp</th>
                    <th>Bắt đầu</th>
                    <th>Kết thúc</th>
                    <th>Trạng thái</th>
                    <th class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $item)
                <tr>
                    <td class="fw-semibold">{{ $item->id }}</td>
                    <td>{{ $item->requester_name }}</td>
                    <td>{{ $item->room->name ?? 'N/A' }}</td>
                    <td class="fw-medium text-dark">{{ $item->title }}</td>
                    <td class="text-muted small">{{ $item->start_time }}</td>
                    <td class="text-muted small">{{ $item->end_time }}</td>
                    <td>
                        @if($item->status == 'approved') 
                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">Đã duyệt</span>
                        @elseif($item->status == 'pending') 
                            <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill">Chờ duyệt</span>
                        @else 
                            <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill">Đã hủy</span> 
                        @endif
                    </td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('meeting_room_bookings.edit', $item->id) }}" class="btn btn-warning btn-sm text-white px-3">
                                Sửa
                            </a>
                            <form action="{{ route('meeting_room_bookings.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Xóa lịch này?');" class="m-0">
                                @csrf 
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm px-3">Xóa</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection