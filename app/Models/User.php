<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'tel',
        'room_number',
    ];
    // 1. ความสัมพันธ์: ลูกบ้าน 1 คน -> แจ้งซ่อมได้หลายใบ
    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'user_id');
    }
    public function skills()
    {
        return $this->belongsToMany(Category::class, 'category_user');
    }

    // ความสัมพันธ์: ช่าง 1 คน -> มีใบงานที่ได้รับมอบหมายหลายใบ
    public function assignedTickets()
    {
        // 'technician_id' คือชื่อคอลัมน์ในตาราง tickets ที่เก็บรหัสช่าง
        return $this->hasMany(Ticket::class, 'technician_id');
    }
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
