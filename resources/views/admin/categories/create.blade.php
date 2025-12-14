@extends('layout')

@section('content')
<div class="max-w-md mx-auto mt-10">
    <a href="{{ route('categories.index') }}" class="text-gray-500 hover:text-blue-600 mb-4 inline-block">⬅️ กลับ</a>

    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
        <h2 class="text-xl font-bold text-gray-800 mb-6">📦 เพิ่มหมวดหมู่ใหม่</h2>

        <form action="{{ route('categories.store') }}" method="POST">
            @csrf
            
            <div class="mb-6">
                <label class="block text-sm font-bold text-gray-700 mb-2">ชื่อหมวดหมู่</label>
                <input type="text" name="name" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none" placeholder="เช่น เครื่องใช้ไฟฟ้า, สวนหย่อม">
                @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded-lg shadow transition">
                บันทึก
            </button>
        </form>
    </div>
</div>
@endsection