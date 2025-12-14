<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    // กำหนด field ที่อนุญาตให้บันทึกข้อมูล
    protected $fillable = [
        'user_id', 
        'category_id', 
        'technician_id', 
        'title', 
        'description', 
        'image_path', 
        'priority', 
        'status'
    ];

    // ใบแจ้งซ่อมนี้ -> เป็นของลูกบ้านคนไหน
    public function requester()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // ใบแจ้งซ่อมนี้ -> ใครเป็นช่างที่รับผิดชอบ
    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    // ใบแจ้งซ่อมนี้ -> อยู่ในหมวดหมู่อะไร
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
