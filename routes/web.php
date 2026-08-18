<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MeetingRoomController;
use App\Http\Controllers\AvCategoryController;
use App\Http\Controllers\AvEquipmentController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\MeetingRoomBookingController;
// Chuyển hướng trang chủ gốc sang trang meeting_rooms
Route::get('/', function () {
    return view('welcome');
});

// Tạo route tự động cho tất cả hàm CRUD
Route::resource('meeting_rooms', MeetingRoomController::class);
Route::resource('av_categories', AvCategoryController::class);
Route::resource('av_equipment', AvEquipmentController::class);
Route::resource('meeting_room_bookings', MeetingRoomBookingController::class);
Route::resource('maintenances', MaintenanceController::class);