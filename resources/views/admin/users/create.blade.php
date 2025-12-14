@extends('layout')

@section('content')
    <div class="max-w-2xl mx-auto">

        <a href="{{ route('users.index') }}"
            class="inline-flex items-center text-gray-500 hover:text-blue-600 mb-6 transition">
            ⬅️ กลับไปหน้ารายชื่อ
        </a>

        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="bg-gray-50 px-8 py-4 border-b">
                <h2 class="text-xl font-bold text-gray-800">👤 เพิ่มสมาชิกใหม่</h2>
                <div class="p-8">
                    @if ($errors->any())
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm" role="alert">
                            <p class="font-bold">เกิดข้อผิดพลาด!</p>
                            <ul class="list-disc ml-5 mt-1 text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('users.store') }}" method="POST"></form>
                    @csrf

                    <div class="p-2">
                        <form action="{{ route('users.store') }}" method="POST">
                            @csrf <div class="mb-5">
                                <label class="block text-sm font-bold text-gray-700 mb-2">ชื่อ-นามสกุล</label>
                                <input type="text" name="name" required
                                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none"
                                    placeholder="เช่น นายสมชาย ใจดี">
                            </div>

                            <div class="mb-5">
                                <label class="block text-sm font-bold text-gray-700 mb-2">อีเมล (สำหรับเข้าสู่ระบบ)</label>
                                <input type="email" name="email" required
                                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none"
                                    placeholder="example@test.com">
                            </div>

                            <div class="mb-5">
                                <label class="block text-sm font-bold text-gray-700 mb-2">บทบาท</label>
                                <select name="role" id="roleSelect" onchange="toggleSkills()" class="...">
                                    <option value="resident">🏠 ลูกบ้าน</option>
                                    <option value="technician">🛠️ ช่างซ่อม</option>
                                    <option value="admin">👮‍♂️ แอดมิน</option>
                                </select>
                            </div>

                            <div id="skillBox" class="mb-5 hidden bg-gray-50 p-4 rounded-lg border border-gray-200">
                                <label class="block text-sm font-bold text-gray-700 mb-2">ความถนัด (สำหรับช่าง)</label>
                                <div class="grid grid-cols-2 gap-2">
                                    @foreach($categories as $category)
                                        <label class="flex items-center space-x-2 cursor-pointer">
                                            <input type="checkbox" name="skills[]" value="{{ $category->id }}"
                                                class="rounded text-blue-600 focus:ring-blue-500">
                                            <span class="text-gray-700">{{ $category->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <script>
                                function toggleSkills() {
                                    const role = document.getElementById('roleSelect').value;
                                    const skillBox = document.getElementById('skillBox');
                                    if (role === 'technician') {
                                        skillBox.classList.remove('hidden');
                                    } else {
                                        skillBox.classList.add('hidden');
                                    }
                                }
                            </script>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">เบอร์โทรศัพท์</label>
                                    <input type="text" name="tel"
                                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none"
                                        placeholder="081-234-5678">
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">เลขห้อง (ถ้ามี)</label>
                                    <input type="text" name="room_number"
                                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none"
                                        placeholder="เช่น 101/55">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">รหัสผ่าน</label>
                                    <input type="password" name="password" required
                                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none"
                                        placeholder="********">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">ยืนยันรหัสผ่าน</label>
                                    <input type="password" name="password_confirmation" required
                                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none"
                                        placeholder="********">
                                </div>
                            </div>

                            <button type="submit"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg shadow-md transition transform hover:scale-105">
                                ✅ บันทึกสมาชิกใหม่
                            </button>

                        </form>
                    </div>
                </div>
            </div>
@endsection