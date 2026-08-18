@extends('layouts.app')

@section('content')
<div class="main-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark m-0">
            <i class="fa-solid fa-door-open text-primary me-2"></i> Danh sách phòng họp
        </h3>
        
        <!-- Nút chuyển sang trang Danh mục thiết bị -->
        <div>
            <a href="{{ route('av_categories.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fa-solid fa-folder-open me-1"></i> Quản lý danh mục thiết bị
            </a>
        </div>
    </div>

    <!-- Hiển thị thông báo Flash Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Khu vực nút chức năng phía trên bảng -->
    <div class="mb-3">
        <a href="{{ route('meeting_rooms.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus me-1"></i> Thêm phòng mới
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên phòng</th>
                    <th>Sức chứa</th>
                    <th>Trạng thái</th>
                    <th class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rooms as $room)
                <tr>
                    <td class="fw-semibold">{{ $room->id }}</td>
                    <td>{{ $room->name }}</td>
                    <td>{{ $room->capacity }} người</td>
                    <td>
                        @if($room->status == 'available')
                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">Sẵn sàng</span>
                        @else
                            <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill">Bảo trì</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <!-- Nút Sửa -->
                            <a href="{{ route('meeting_rooms.edit', $room->id) }}" class="btn btn-warning btn-sm text-white px-3">
                                Sửa
                            </a>

                            <!-- Nút Xóa an toàn bằng POST/DELETE -->
                            <form action="{{ route('meeting_rooms.destroy', $room->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa?');" class="m-0">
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