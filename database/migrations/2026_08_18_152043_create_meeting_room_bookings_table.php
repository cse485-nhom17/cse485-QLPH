<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('meeting_room_bookings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('meeting_room_id')->constrained('meeting_rooms')->cascadeOnDelete();
        $table->string('requester_name'); // Tên người đặt
        $table->string('title'); // Tiêu đề cuộc họp
        $table->dateTime('start_time'); // Thời gian bắt đầu
        $table->dateTime('end_time'); // Thời gian kết thúc
        $table->enum('status', ['pending', 'approved', 'cancelled'])->default('pending'); // Trạng thái
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meeting_room_bookings');
    }
};
