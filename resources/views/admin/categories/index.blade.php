@extends('layout')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">📂 จัดการหมวดหมู่งานซ่อม</h2>
        <a href="{{ route('categories.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-bold shadow transition">
            + เพิ่มหมวดหมู่
        </a>
    </div>

    <div class="bg-white shadow-md rounded-xl overflow-hidden border border-gray-100">
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-gray-700 uppercase text-xs font-bold border-b">
                <tr>
                    <th class="px-6 py-3">#</th>
                    <th class="px-6 py-3">ชื่อหมวดหมู่</th>
                    <th class="px-6 py-3 text-right">จัดการ</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($categories as $index => $category)
                <tr class="hover:bg-blue-50 transition">
                    <td class="px-6 py-4 text-gray-500">{{ $index + 1 }}</td>
                    <td class="px-6 py-4 font-bold text-gray-800">{{ $category->name }}</td>
                    <td class="px-6 py-4 text-right">
                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('ยืนยันลบหมวดหมู่นี้?');" class="inline">
                            @csrf @method('DELETE')
                            <button class="text-red-500 hover:text-red-700 font-bold text-sm bg-red-50 hover:bg-red-100 px-3 py-1 rounded transition">
                                ลบ
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection