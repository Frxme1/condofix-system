<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use App\Models\Category;

class UserController extends Controller
{
    // 1. แสดงรายชื่อทั้งหมด
    public function index()
    {
        // ดึงข้อมูล เรียงจากใหม่ไปเก่า
        $users = User::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    // 2. เปิดหน้าฟอร์ม "เพิ่มสมาชิกใหม่"
    public function create()
    {
        $categories = Category::all(); // ดึงหมวดหมู่ทั้งหมด (ไฟฟ้า, ประปา, ...)
        return view('admin.users.create', compact('categories'));
    }

    // 3. บันทึกสมาชิกใหม่ลงฐานข้อมูล
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed'],
            'role' => ['required'], // resident, technician, admin
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'tel' => $request->tel ?? null,
            'room_number' => $request->room_number ?? null,
        ]);

        // ✅✅✅ ส่วนที่ต้องเพิ่ม: บันทึก Skill ช่าง
        // ถ้า role เป็นช่าง และมีการติ๊กเลือก skills มา
        if ($request->role == 'technician' && $request->has('skills')) {
            $user->skills()->attach($request->skills);
        }

        return redirect()->route('users.index')->with('success', 'เพิ่มสมาชิกเรียบร้อยแล้ว!');
    }

    // 4. ลบสมาชิก
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return back()->with('success', 'ลบสมาชิกเรียบร้อยแล้ว');
    }
}