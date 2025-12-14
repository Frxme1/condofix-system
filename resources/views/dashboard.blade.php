<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('เมนูหลัก') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h3 class="text-lg font-bold mb-6">
                        👋 สวัสดีคุณ {{ Auth::user()->name }}
                        <span class="text-sm bg-gray-200 px-2 py-1 rounded-full text-gray-600">
                            (สถานะ: {{ ucfirst(Auth::user()->role) }})
                        </span>
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        @if(Auth::user()->role == 'resident')
                            <a href="{{ route('tickets.create') }}"
                                class="block p-6 bg-blue-50 border-2 border-blue-200 rounded-xl hover:bg-blue-100 hover:scale-105 transition transform text-center cursor-pointer shadow-sm">
                                <div class="text-5xl mb-3">📝</div>
                                <div class="text-xl font-bold text-blue-800">แจ้งซ่อมใหม่</div>
                                <p class="text-gray-600 text-sm mt-1">แจ้งปัญหาที่พบในห้องชุด</p>
                            </a>

                            <a href="{{ route('tickets.index') }}"
                                class="block p-6 bg-green-50 border-2 border-green-200 rounded-xl hover:bg-green-100 hover:scale-105 transition transform text-center cursor-pointer shadow-sm">
                                <div class="text-5xl mb-3">📋</div>
                                <div class="text-xl font-bold text-green-800">ติดตามสถานะ</div>
                                <p class="text-gray-600 text-sm mt-1">ดูประวัติการแจ้งซ่อมของคุณ</p>
                            </a>
                        @endif

                        @if(Auth::user()->role == 'technician')
                            <a href="{{ route('tickets.jobs') }}"
                                class="block p-6 bg-orange-50 border-2 border-orange-200 rounded-xl hover:bg-orange-100 hover:scale-105 transition transform text-center cursor-pointer shadow-sm">
                                <div class="text-5xl mb-3">🧰</div>
                                <div class="text-xl font-bold text-orange-800">งานที่ต้องทำ (My Jobs)</div>
                                <p class="text-gray-600 text-sm mt-1">ดูรายการงานที่ได้รับมอบหมาย</p>
                            </a>
                        @endif
                        
                        @if(Auth::id() == 1)
                            <div class="col-span-1 md:col-span-2 mt-4">
                                <a href="{{ route('admin.dashboard') }}"
                                    class="block p-6 bg-purple-50 border-2 border-purple-200 rounded-xl hover:bg-purple-100 transition text-center cursor-pointer shadow-sm">
                                    <div class="text-5xl mb-3">📊</div>
                                    <div class="text-xl font-bold text-purple-800">แดชบอร์ดผู้บริหาร</div>
                                    <p class="text-gray-600 text-sm mt-1">ดูสถิติและงานทั้งหมดในระบบ</p>
                                </a>
                            </div>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>