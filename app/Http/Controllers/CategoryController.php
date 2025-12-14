<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // 1. แสดงรายการหมวดหมู่ทั้งหมด
    public function index()
    {
        $categories = Category::all(); // ดึงมาทั้งหมด
        return view('admin.categories.index', compact('categories'));
    }

    // 2. หน้าฟอร์มเพิ่มหมวดหมู่
    public function create()
    {
        return view('admin.categories.create');
    }

    // 3. บันทึกข้อมูล
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        Category::create([
            'name' => $request->name
        ]);

        return redirect()->route('categories.index')->with('success', 'เพิ่มหมวดหมู่เรียบร้อยแล้ว!');
    }

    // 4. ลบหมวดหมู่
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return back()->with('success', 'ลบหมวดหมู่เรียบร้อยแล้ว');
    }
}