<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('av_equipment', function (Blueprint $table) {
        $table->id();
        // Khóa ngoại, chặn xóa category nếu đang có thiết bị
        $table->foreignId('category_id')->constrained('av_categories')->onDelete('restrict'); 
        $table->string('code')->unique(); // Mã thiết bị (VD: MC-01)
        $table->string('name');
        $table->enum('status', ['active', 'broken', 'maintenance'])->default('active');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('av_equipment');
    }
};
