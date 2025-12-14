@extends('layout')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">👥 จัดการรายชื่อผู้ใช้</h2>
        <a href="{{ route('users.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-bold shadow transition">
            + เพิ่มสมาชิกใหม่
        </a>
    </div>

    <div class="bg-white shadow-md rounded-xl overflow-hidden border border-gray-100">
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-gray-700 uppercase text-xs font-bold border-b">
                <tr>
                    <th class="px-6 py-3">ชื่อ-นามสกุล</th>
                    <th class="px-6 py-3">บทบาท</th>
                    <th class="px-6 py-3">ห้อง / เบอร์โทร</th>
                    <th class="px-6 py-3">วันที่สมัคร</th>
                    <th class="px-6 py-3 text-right">จัดการ</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($users as $user)
                <tr class="hover:bg-blue-50 transition">
                    <td class="px-6 py-4">
                        <div class="font-bold text-gray-800">{{ $user->name }}</div>
                        <div class="text-xs text-gray-500">{{ $user->email }}</div>
                    </td>
                    <td class="px-6 py-4">
                        @if($user->role == 'admin')
                            <span class="bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded-full font-bold">Admin</span>
                        @elseif($user->role == 'technician')
                            <span class="bg-orange-100 text-orange-800 text-xs px-2 py-1 rounded-full font-bold">ช่างซ่อม</span>
                        @else
                            <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full font-bold">ลูกบ้าน</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm">
                        @if($user->room_number) 🏠 {{ $user->room_number }} <br> @endif
                        @if($user->tel) 📞 {{ $user->tel }} @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{ $user->created_at->format('d/m/Y') }}
                    </td>
                    <td class="px-6 py-4 text-right">
                        @if($user->id !== Auth::id()) <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('ยืนยันที่จะลบสมาชิกคนนี้?');" class="inline">
                                @csrf @method('DELETE')
                                <button class="text-red-500 hover:text-red-700 font-bold text-sm bg-red-50 hover:bg-red-100 px-3 py-1 rounded transition">
                                    ลบ
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="p-4">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection