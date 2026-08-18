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
    Schema::create('meeting_rooms', function (Blueprint $table) {
        $table->id();$table->string('name')->unique(); // Tên phòng không được trùng
        $table->integer('capacity'); // Sức chứa
        $table->string('location')->nullable(); // Vị trí (Tầng 1, Tòa A...)
        $table->enum('status', ['available', 'maintenance'])->default('available');$table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meeting_rooms');
    }
};
