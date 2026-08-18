<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý phòng họp và hội thảo</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #f8fafc;
            margin: 0;
            overflow-x: hidden;
        }

        .dashboard-container {
            width: 100%;
            max-width: 900px;
            padding: 20px;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 50px 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            text-align: center;
        }

        .title-main {
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 10px;
            background: linear-gradient(90deg, #38bdf8, #818cf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .subtitle {
            color: #94a3b8;
            font-size: 1.05rem;
            margin-bottom: 40px;
        }

        .module-btn {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 14px;
            padding: 22px 20px;
            color: #ffffff;
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            text-align: left;
        }

        .module-btn:hover {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(56, 189, 248, 0.5);
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(56, 189, 248, 0.2);
            color: #ffffff;
        }

        .module-icon {
            font-size: 28px;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            margin-right: 20px;
            flex-shrink: 0;
        }

        .bg-room { background: rgba(14, 165, 233, 0.2); color: #38bdf8; }
        .bg-av { background: rgba(168, 85, 247, 0.2); color: #c084fc; }
        .bg-booking { background: rgba(34, 197, 94, 0.2); color: #4ade80; }
        .bg-maintenance { background: rgba(234, 179, 8, 0.2); color: #facc15; }

        .module-info h5 {
            font-weight: 600;
            font-size: 1.15rem;
            margin-bottom: 4px;
        }

        .module-info p {
            color: #94a3b8;
            font-size: 0.85rem;
            margin: 0;
        }

        .footer-text {
            margin-top: 30px;
            font-size: 0.85rem;
            color: #64748b;
        }
    </style>
</head>
<body>

    <div class="dashboard-container">
        <div class="glass-card">
            <h1 class="title-main">Quản lý phòng họp và hội thảo</h1>
            <p class="subtitle">Hệ thống quản lý cơ sở vật chất, thiết bị AV, lịch đặt phòng & bảo trì thông minh</p>
            
            <div class="row g-4">
                <!-- Quản lý Phòng họp -->
                <div class="col-md-6">
                    <a href="{{ route('meeting_rooms.index') }}" class="module-btn">
                        <div class="module-icon bg-room">
                            <i class="fa-solid fa-door-open"></i>
                        </div>
                        <div class="module-info">
                            <h5>Quản lý Phòng họp</h5>
                            <p>Danh sách phòng, sức chứa & trạng thái</p>
                        </div>
                    </a>
                </div>

                <!-- Quản lý Thiết bị AV -->
                <div class="col-md-6">
                    <a href="{{ route('av_equipment.index') }}" class="module-btn">
                        <div class="module-icon bg-av">
                            <i class="fa-solid fa-tv"></i>
                        </div>
                        <div class="module-info">
                            <h5>Thiết bị AV & Danh mục</h5>
                            <p>Quản lý trang thiết bị trong phòng</p>
                        </div>
                    </a>
                </div>

                <!-- Quản lý Lịch đặt phòng -->
                <div class="col-md-6">
                    <a href="{{ route('meeting_room_bookings.index') }}" class="module-btn">
                        <div class="module-icon bg-booking">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                        <div class="module-info">
                            <h5>Lịch đặt phòng họp</h5>
                            <p>Theo dõi lịch hẹn & thời gian sử dụng</p>
                        </div>
                    </a>
                </div>

                <!-- Nhật ký bảo trì -->
                <div class="col-md-6">
                    <a href="{{ route('maintenances.index') }}" class="module-btn">
                        <div class="module-icon bg-maintenance">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                        </div>
                        <div class="module-info">
                            <h5>Nhật ký Bảo trì</h5>
                            <p>Ghi nhận sự cố, chi phí & sửa chữa</p>
                        </div>
                    </a>
                </div>
            </div>

            <div class="footer-text">
                Bộ Môn Công Nghê Web &bull; Phát triển bởi trò thầy HiếuTC
            </div>
        </div>
    </div>

</body>
</html>