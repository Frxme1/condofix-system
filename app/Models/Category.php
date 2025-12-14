<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // อนุญาตให้ใส่ข้อมูลลงใน field นี้ได้ (ป้องกัน Mass Assignment)
    protected $fillable = ['name'];

    // หมวดหมู่นี้ -> มีใบแจ้งซ่อมอะไรบ้าง
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
    
    // หมวดหมู่นี้ -> มีช่างคนไหนถนัดบ้าง
    public function technicians()
    {
        return $this->belongsToMany(User::class, 'technician_skills', 'category_id', 'user_id');
    }
}
