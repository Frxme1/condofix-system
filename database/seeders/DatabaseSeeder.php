<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
{
    // 1. สร้าง User แอดมิน (เอาไว้ login โชว์อาจารย์)
    \App\Models\User::create([
        'name' => 'Admin User',
        'email' => 'admin@test.com',
        'password' => bcrypt('admin'), // รหัส: password
        'role' => 'admin',
    ]);

    // 2. สร้างช่าง (Technician)
    \App\Models\User::create([
        'name' => 'พี่ช่างไฟ',
        'email' => 'tech@test.com',
        'password' => bcrypt('tech'),
        'role' => 'technician',
    ]);
    
    // 3. สร้างลูกบ้าน (Resident)
    \App\Models\User::create([
        'name' => 'ลูกบ้าน เอ',
        'email' => 'resident@test.com',
        'password' => bcrypt('resident'),
        'role' => 'resident',
        'room_number' => '99/99'
    ]);

    // 4. สร้างหมวดหมู่พื้นฐาน
    \App\Models\Category::create(['name' => 'ไฟฟ้า']);
    \App\Models\Category::create(['name' => 'ประปา']);
    \App\Models\Category::create(['name' => 'เครื่องปรับอากาศ']);
    \App\Models\Category::create(['name' => 'ทั่วไป']);
}
}