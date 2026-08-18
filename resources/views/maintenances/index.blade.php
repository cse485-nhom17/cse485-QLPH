@extends('layouts.app')

@section('content')
<div class="main-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark m-0">
            <i class="fa-solid fa-screwdriver-wrench text-primary me-2"></i> Nhật ký Bảo trì Thiết bị AV
        </h3>
        <div>
            <a href="{{ route('av_equipment.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fa-solid fa-tv me-1"></i> Quản lý Thiết bị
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
        <a href="{{ route('maintenances.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus me-1"></i> Thêm nhật ký bảo trì
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Thiết bị</th>
                    <th>Mô tả sự cố</th>
                    <th>Ngày bảo trì</th>
                    <th>Chi phí (VNĐ)</th>
                    <th>Trạng thái</th>
                    <th class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($maintenances as $item)
                <tr>
                    <td class="fw-semibold">{{ $item->id }}</td>
                    <td class="fw-medium text-dark">{{ $item->equipment->name ?? 'N/A' }}</td>
                    <td class="text-muted">{{ $item->issue_description }}</td>
                    <td>{{ $item->maintenance_date }}</td>
                    <td class="fw-semibold text-danger">{{ number_format($item->cost) }}</td>
                    <td>
                        @if($item->status == 'completed') 
                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">Đã hoàn thành</span>
                        @else 
                            <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill">Đang sửa chữa</span> 
                        @endif
                    </td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('maintenances.edit', $item->id) }}" class="btn btn-warning btn-sm text-white px-3">
                                Sửa
                            </a>
                            <form action="{{ route('maintenances.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Xóa nhật ký này?');" class="m-0">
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