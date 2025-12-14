<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายละเอียดงาน #{{ $ticket->id }} - CondoFix</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Sarabun', sans-serif; -webkit-tap-highlight-color: transparent; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        
        @keyframes fade-in-up {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up { animation: fade-in-up 0.5s ease-out forwards; }
        
        @keyframes pulse-soft {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        .animate-pulse-soft { animation: pulse-soft 2s infinite; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen pb-32">

    <div class="relative pb-10 rounded-b-[40px] shadow-xl overflow-hidden transition-colors duration-500
        @if($ticket->status == 'pending') bg-gray-800
        @elseif($ticket->status == 'assigned' || $ticket->status == 'in_progress') bg-blue-600
        @elseif($ticket->status == 'verify') bg-orange-500
        @elseif($ticket->status == 'closed') bg-green-600 @endif">
        
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                <path d="M0 100 C 20 0 50 0 100 100 Z" fill="white" />
            </svg>
        </div>

        <div class="relative z-10 px-5 pt-6">
            <div class="flex items-center justify-between text-white mb-6">
                <a href="{{ route('tickets.index') }}" class="bg-white/20 p-2 rounded-full hover:bg-white/30 backdrop-blur-md transition">
                    <i data-lucide="arrow-left" class="w-6 h-6"></i>
                </a>
                <div class="text-lg font-bold tracking-wide">TICKET #{{ $ticket->id }}</div>
                <button onclick="window.print()" class="bg-white/20 p-2 rounded-full hover:bg-white/30 backdrop-blur-md transition">
                    <i data-lucide="printer" class="w-6 h-6"></i>
                </button>
            </div>

            <div class="flex flex-col items-center text-white animate-fade-in-up">
                <div class="w-20 h-20 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center mb-3 shadow-lg ring-4 ring-white/10">
                    @if($ticket->status == 'pending') <i data-lucide="clock" class="w-10 h-10"></i>
                    @elseif($ticket->status == 'assigned') <i data-lucide="user-check" class="w-10 h-10"></i>
                    @elseif($ticket->status == 'in_progress') <i data-lucide="wrench" class="w-10 h-10 animate-spin-slow"></i>
                    @elseif($ticket->status == 'verify') <i data-lucide="search" class="w-10 h-10"></i>
                    @elseif($ticket->status == 'closed') <i data-lucide="check-circle-2" class="w-10 h-10"></i> @endif
                </div>
                <h1 class="text-3xl font-bold mb-1">
                    @if($ticket->status == 'pending') รอดำเนินการ
                    @elseif($ticket->status == 'assigned') ช่างรับงานแล้ว
                    @elseif($ticket->status == 'in_progress') กำลังซ่อมแซม
                    @elseif($ticket->status == 'verify') รอตรวจสอบ
                    @elseif($ticket->status == 'closed') เสร็จสิ้นเรียบร้อย @endif
                </h1>
                <p class="opacity-80 text-sm">อัปเดตล่าสุด: {{ $ticket->updated_at->diffForHumans() }}</p>
            </div>
        </div>
    </div>

    <div class="px-5 -mt-8 relative z-20 space-y-5">

        @if($ticket->technician)
        <div class="bg-white p-5 rounded-3xl shadow-lg border border-gray-100 flex items-center justify-between animate-fade-in-up" style="animation-delay: 100ms">
            <div class="flex items-center">
                <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center text-xl font-bold mr-4">
                    {{ substr($ticket->technician->name, 0, 1) }}
                </div>
                <div>
                    <div class="text-xs text-gray-500 font-bold uppercase tracking-wider">ช่างผู้รับผิดชอบ</div>
                    <div class="text-lg font-bold text-gray-800">{{ $ticket->technician->name }}</div>
                    <div class="text-sm text-gray-500 flex items-center">
                        <i data-lucide="star" class="w-3 h-3 text-yellow-400 fill-yellow-400 mr-1"></i>
                        4.9 (50 งาน)
                    </div>
                </div>
            </div>
            <a href="tel:{{ $ticket->technician->tel ?? '#' }}" class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center text-white shadow-lg shadow-green-200 active:scale-90 transition">
                <i data-lucide="phone" class="w-6 h-6"></i>
            </a>
        </div>
        @endif

        <div class="bg-white p-6 rounded-3xl shadow-lg border border-gray-100 animate-fade-in-up" style="animation-delay: 200ms">
            <div class="flex items-start justify-between mb-4">
                <div class="bg-gray-50 px-3 py-1 rounded-lg text-sm font-bold text-gray-600 flex items-center">
                    <i data-lucide="tag" class="w-4 h-4 mr-2"></i>
                    {{ $ticket->category->name }}
                </div>
                @if($ticket->priority == 'critical')
                    <div class="bg-red-100 text-red-600 px-3 py-1 rounded-lg text-sm font-bold flex items-center animate-pulse">
                        <i data-lucide="flame" class="w-4 h-4 mr-1"></i> วิกฤต
                    </div>
                @elseif($ticket->priority == 'high')
                    <div class="bg-orange-100 text-orange-600 px-3 py-1 rounded-lg text-sm font-bold">ด่วนมาก</div>
                @else
                    <div class="bg-green-100 text-green-600 px-3 py-1 rounded-lg text-sm font-bold">ปกติ</div>
                @endif
            </div>

            <h2 class="text-2xl font-bold text-gray-800 mb-2">{{ $ticket->title }}</h2>
            <p class="text-gray-600 leading-relaxed text-lg">
                {{ $ticket->description }}
            </p>

            <div class="mt-6 pt-6 border-t border-gray-100 grid grid-cols-2 gap-4">
                <div>
                    <div class="text-xs text-gray-400 mb-1">วันที่แจ้ง</div>
                    <div class="font-bold text-gray-700 flex items-center">
                        <i data-lucide="calendar" class="w-4 h-4 mr-2 text-blue-500"></i>
                        {{ $ticket->created_at->format('d/m/Y') }}
                    </div>
                </div>
                <div>
                    <div class="text-xs text-gray-400 mb-1">เวลา</div>
                    <div class="font-bold text-gray-700 flex items-center">
                        <i data-lucide="clock" class="w-4 h-4 mr-2 text-blue-500"></i>
                        {{ $ticket->created_at->format('H:i') }} น.
                    </div>
                </div>
            </div>
        </div>

        <div class="animate-fade-in-up" style="animation-delay: 300ms">
            <h3 class="text-lg font-bold text-gray-800 mb-3 ml-2 flex items-center">
                <i data-lucide="image" class="w-5 h-5 mr-2"></i>
                รูปภาพประกอบ
            </h3>
            
            @if($ticket->image_path)
                <div class="relative group cursor-pointer overflow-hidden rounded-3xl shadow-lg" onclick="openLightbox('{{ asset('storage/' . $ticket->image_path) }}')">
                    <img src="{{ asset('storage/' . $ticket->image_path) }}" class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-black/20 group-hover:bg-black/40 transition-colors flex items-center justify-center">
                        <i data-lucide="zoom-in" class="w-10 h-10 text-white opacity-0 group-hover:opacity-100 transition-opacity transform translate-y-4 group-hover:translate-y-0"></i>
                    </div>
                </div>
            @else
                <div class="bg-gray-100 rounded-3xl h-32 flex flex-col items-center justify-center text-gray-400 border-2 border-dashed border-gray-200">
                    <i data-lucide="image-off" class="w-8 h-8 mb-2 opacity-50"></i>
                    <span>ไม่มีรูปภาพแนบมา</span>
                </div>
            @endif
        </div>

    </div>

    @if($ticket->status == 'verify' && Auth::user()->role == 'resident')
    <div class="fixed bottom-0 left-0 right-0 p-5 bg-white border-t border-gray-100 shadow-[0_-10px_40px_rgba(0,0,0,0.1)] z-50 rounded-t-3xl">
        <form action="{{ route('tickets.close', $ticket->id) }}" method="POST">
            @csrf @method('PATCH')
            <button type="submit" class="w-full bg-green-600 text-white py-4 rounded-2xl text-xl font-bold shadow-lg shadow-green-300 active:scale-95 transition-transform flex items-center justify-center">
                <i data-lucide="check-circle" class="w-6 h-6 mr-2"></i>
                ยืนยันปิดงานซ่อม
            </button>
        </form>
    </div>
    @endif

    @if($ticket->status == 'assigned' && Auth::user()->role == 'technician')
    <div class="fixed bottom-0 left-0 right-0 p-5 bg-white border-t border-gray-100 shadow-[0_-10px_40px_rgba(0,0,0,0.1)] z-50 rounded-t-3xl">
        <form action="{{ route('tickets.updateStatus', $ticket->id) }}" method="POST">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="in_progress">
            <button type="submit" class="w-full bg-blue-600 text-white py-4 rounded-2xl text-xl font-bold shadow-lg shadow-blue-300 active:scale-95 transition-transform flex items-center justify-center">
                <i data-lucide="play" class="w-6 h-6 mr-2"></i>
                เริ่มดำเนินการซ่อม
            </button>
        </form>
    </div>
    @endif

    <div id="lightbox" class="fixed inset-0 bg-black/90 z-[60] hidden flex items-center justify-center p-4 backdrop-blur-sm" onclick="closeLightbox()">
        <img id="lightboxImg" src="" class="max-w-full max-h-full rounded-lg shadow-2xl">
        <button class="absolute top-5 right-5 text-white bg-white/10 p-2 rounded-full hover:bg-white/20">
            <i data-lucide="x" class="w-8 h-8"></i>
        </button>
    </div>

    <script>
        lucide.createIcons();

        function openLightbox(src) {
            document.getElementById('lightboxImg').src = src;
            document.getElementById('lightbox').classList.remove('hidden');
        }

        function closeLightbox() {
            document.getElementById('lightbox').classList.add('hidden');
        }
    </script>
    
    <style>
        @media print {
            body { background: white; }
            .bg-gray-800, .bg-blue-600, .bg-orange-500, .bg-green-600 { background: white !important; color: black !important; box-shadow: none !important; }
            .text-white { color: black !important; }
            button, a, .fixed { display: none !important; } /* ซ่อนปุ่มตอนพิมพ์ */
            .shadow-xl, .shadow-lg { box-shadow: none !important; border: 1px solid #ddd; }
        }
    </style>
</body>
</html>