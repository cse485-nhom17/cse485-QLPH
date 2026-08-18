<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Phòng họp & Hội thảo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f6f9; color: #334155; }
        .navbar-custom { background: #ffffff; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 12px 0; }
        .navbar-brand { font-weight: 700; color: #0f172a !important; }
        .main-card { background: #ffffff; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); border: 1px solid #e2e8f0; padding: 30px; margin-top: 30px; margin-bottom: 50px; }
        .table thead th { background-color: #f8fafc; color: #475569; font-weight: 600; border-bottom: 2px solid #e2e8f0; text-transform: uppercase; font-size: 0.8rem; }
        .table tbody td { vertical-align: middle; color: #334155; padding: 14px 12px; }
        .btn { border-radius: 8px; font-weight: 500; padding: 8px 16px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="fa-solid fa-building-shield text-primary me-2"></i> Quản Lý Phòng Họp & Hội Thảo
            </a>
            <div class="ms-auto d-flex gap-2">
                <a href="{{ route('meeting_rooms.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-door-open me-1"></i> Phòng họp</a>
                <a href="{{ route('av_equipment.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-tv me-1"></i> Thiết bị AV</a>
                <a href="{{ route('meeting_room_bookings.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-calendar-check me-1"></i> Đặt phòng</a>
                <a href="{{ route('maintenances.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-screwdriver-wrench me-1"></i> Bảo trì</a>
            </div>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>