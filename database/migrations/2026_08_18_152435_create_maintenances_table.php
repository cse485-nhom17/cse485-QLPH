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
    Schema::create('maintenances', function (Blueprint $table) {
        $table->id();
        $table->foreignId('av_equipment_id')->constrained('av_equipment')->cascadeOnDelete();
        $table->text('issue_description'); // Mô tả lỗi
        $table->date('maintenance_date'); // Ngày bảo trì
        $table->decimal('cost', 10, 2)->default(0); // Chi phí sửa chữa
        $table->enum('status', ['in_progress', 'completed'])->default('in_progress'); // Đang sửa / Hoàn thành
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenances');
    }
};
