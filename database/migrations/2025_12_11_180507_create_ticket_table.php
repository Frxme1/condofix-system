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
        Schema::create('tickets', function (Blueprint $table) {
        $table->id();
        // FK: ใครแจ้งซ่อม
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); 
        // FK: หมวดหมู่ (เช่น ประปา, ไฟฟ้า)
        $table->foreignId('category_id')->constrained('categories');
        // FK: ช่างที่รับงาน (Nullable เพราะตอนแรกยังไม่มีคนรับ)
        $table->foreignId('technician_id')->nullable()->constrained('users')->onDelete('set null');
        
        $table->string('title'); // หัวข้อ
        $table->text('description')->nullable(); // รายละเอียด
        $table->string('image_path')->nullable(); // รูปภาพ
        
        // Enum: ความเร่งด่วน (critical, high, medium, low)
        $table->enum('priority', ['critical', 'high', 'medium', 'low'])->default('medium');
        
        // Enum: สถานะงาน
        $table->enum('status', ['pending', 'assigned', 'in_progress', 'verify', 'closed'])->default('pending');
        
        $table->timestamps(); // created_at, updated_at
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket');
    }
};
