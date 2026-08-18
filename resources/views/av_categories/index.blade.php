@extends('layouts.app')

@section('content')
<div class="main-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark m-0">
            <i class="fa-solid fa-folder-open text-primary me-2"></i> Danh sách danh mục thiết bị
        </h3>
        
        <!-- Nhóm các nút chuyển trang qua lại giữa các mục quản lý -->
        <div class="d-flex gap-2">
            <a href="{{ route('meeting_rooms.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fa-solid fa-door-open me-1"></i> Quản lý Phòng họp
            </a>
            <a href="{{ route('av_equipment.index') }}" class="btn btn-outline-primary btn-sm">
                <i class="fa-solid fa-tv me-1"></i> Quản lý Thiết bị AV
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

    <!-- Hiển thị thông báo lỗi khi không thể xóa -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="mb-3">
        <a href="{{ route('av_categories.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus me-1"></i> Thêm danh mục mới
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên danh mục</th>
                    <th>Mô tả</th>
                    <th class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $cat)
                <tr>
                    <td class="fw-semibold">{{ $cat->id }}</td>
                    <td>{{ $cat->name }}</td>
                    <td class="text-muted">{{ $cat->description ?? 'Không có' }}</td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('av_categories.edit', $cat->id) }}" class="btn btn-warning btn-sm text-white px-3">
                                Sửa
                            </a>
                            <form action="{{ route('av_categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa danh mục này?');" class="m-0">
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