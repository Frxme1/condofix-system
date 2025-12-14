<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายการแจ้งซ่อม - CondoFix</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Sarabun', sans-serif; -webkit-tap-highlight-color: transparent; }
        
        /* ซ่อน Scrollbar แต่ยังเลื่อนได้ */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* Animation */
        @keyframes slide-up {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .animate-slide-up { animation: slide-up 0.5s ease-out forwards; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen pb-24">

    <div class="fixed top-0 left-0 right-0 bg-gradient-to-r from-blue-600 to-indigo-700 text-white shadow-xl z-30 px-5 py-6 rounded-b-3xl">
        <div class="flex items-center justify-between mb-4">
            <div>
                <div class="text-xs opacity-80 font-medium tracking-wide">WELCOME BACK</div>
                <div class="text-2xl font-bold">ประวัติการแจ้งซ่อม</div>
            </div>
            <div class="ml-4 flex items-center gap-3 border-l pl-4 border-white/20">
                    <span class="hidden md:inline text-xs md:text-sm opacity-90">
                        {{ Auth::user()->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-white hover:text-red-300 transition" title="ออกจากระบบ">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </button>
                    </form>
                </div>
        </div>

        <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-4 flex items-center justify-between shadow-inner">
            <div class="text-center flex-1 border-r border-white/20">
                <div class="text-2xl font-bold">{{ $tickets->count() }}</div>
                <div class="text-xs opacity-75">ทั้งหมด</div>
            </div>
            <div class="text-center flex-1 border-r border-white/20">
                <div class="text-2xl font-bold">{{ $tickets->whereIn('status', ['pending', 'assigned'])->count() }}</div>
                <div class="text-xs opacity-75">รอดำเนินการ</div>
            </div>
            <div class="text-center flex-1">
                <div class="text-2xl font-bold text-green-300">{{ $tickets->where('status', 'closed')->count() }}</div>
                <div class="text-xs opacity-75">เสร็จสิ้น</div>
            </div>
        </div>
    </div>

    <div class="pt-52 px-5">
        
        <div class="flex space-x-3 overflow-x-auto no-scrollbar pb-4 mb-2" id="filterTabs">
            <button onclick="filterTickets('all')" class="filter-btn active bg-gray-900 text-white px-5 py-2 rounded-full text-sm font-bold shadow-md whitespace-nowrap transition-all">
                ทั้งหมด
            </button>
            <button onclick="filterTickets('pending')" class="filter-btn bg-white text-black px-5 py-2 rounded-full text-sm font-bold shadow-sm whitespace-nowrap transition-all">
                ⏳ รอดำเนินการ
            </button>
            <button onclick="filterTickets('in_progress')" class="filter-btn bg-white text-gray-600 px-5 py-2 rounded-full text-sm font-bold shadow-sm whitespace-nowrap transition-all">
                🔧 กำลังซ่อม
            </button>
            <button onclick="filterTickets('closed')" class="filter-btn bg-white text-gray-600 px-5 py-2 rounded-full text-sm font-bold shadow-sm whitespace-nowrap transition-all">
                ✅ เสร็จสิ้น
            </button>
        </div>

        <div class="space-y-4" id="ticketList">
            @forelse($tickets as $index => $ticket)
            <div class="ticket-card group bg-white p-5 rounded-3xl shadow-sm hover:shadow-md transition-all duration-300 animate-slide-up" 
                 style="animation-delay: {{ $index * 100 }}ms"
                 data-status="{{ $ticket->status }}">
                
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center">
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-xl mr-3 shadow-inner
                            @if($ticket->category->name == 'ประปา') bg-blue-100 text-blue-600
                            @elseif($ticket->category->name == 'ไฟฟ้า') bg-yellow-100 text-yellow-600
                            @elseif(str_contains($ticket->category->name, 'แอร์')) bg-cyan-100 text-cyan-600
                            @else bg-purple-100 text-purple-600 @endif">
                            @if($ticket->category->name == 'ประปา') 💧
                            @elseif($ticket->category->name == 'ไฟฟ้า') ⚡
                            @elseif(str_contains($ticket->category->name, 'แอร์')) ❄️
                            @else 🔧 @endif
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800 text-lg leading-tight">{{ $ticket->title }}</h3>
                            <div class="text-xs text-gray-500 font-medium mt-1">
                                #{{ $ticket->id }} • {{ $ticket->created_at->format('d M Y') }}
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex flex-col items-end">
                        @if($ticket->priority == 'critical' || $ticket->priority == 'high')
                            <span class="w-3 h-3 bg-red-500 rounded-full shadow-lg shadow-red-200 animate-pulse"></span>
                        @elseif($ticket->priority == 'medium')
                            <span class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg shadow-yellow-200"></span>
                        @else
                            <span class="w-3 h-3 bg-green-500 rounded-full shadow-lg shadow-green-200"></span>
                        @endif
                    </div>
                </div>

                <p class="text-gray-600 text-sm mb-4 line-clamp-2 pl-1">
                    {{ Str::limit($ticket->description, 80) }}
                </p>

                <div class="border-t border-gray-100 pt-3 flex items-center justify-between">
                    <span class="px-3 py-1 rounded-full text-xs font-bold flex items-center gap-1
                        @if($ticket->status == 'pending') bg-gray-100 text-gray-600
                        @elseif($ticket->status == 'assigned') bg-blue-50 text-blue-600
                        @elseif($ticket->status == 'in_progress') bg-indigo-50 text-indigo-600
                        @elseif($ticket->status == 'verify') bg-orange-50 text-orange-600
                        @elseif($ticket->status == 'closed') bg-green-50 text-green-600 @endif">
                        
                        @if($ticket->status == 'pending') ⏳ รอดำเนินการ
                        @elseif($ticket->status == 'assigned') 👨‍🔧 ช่างรับงานแล้ว
                        @elseif($ticket->status == 'in_progress') 🔧 กำลังซ่อม
                        @elseif($ticket->status == 'verify') 🕵️ รอตรวจสอบ
                        @elseif($ticket->status == 'closed') 🎉 เสร็จสิ้น @endif
                    </span>

                    <a href="{{ route('tickets.show', $ticket->id) }}" class="flex items-center text-sm font-bold text-blue-600 hover:text-blue-800 transition">
                        รายละเอียด
                        <i data-lucide="chevron-right" class="w-4 h-4 ml-1"></i>
                    </a>
                </div>
            </div>
            @empty
            <div class="text-center py-10 opacity-60">
                <i data-lucide="inbox" class="w-16 h-16 mx-auto mb-4 text-gray-300"></i>
                <p class="text-gray-500">ยังไม่มีประวัติการแจ้งซ่อม</p>
            </div>
            @endforelse
        </div>
    </div>

    <a href="{{ route('tickets.create') }}" 
       class="fixed bottom-6 right-6 w-16 h-16 bg-blue-600 text-white rounded-full shadow-2xl shadow-blue-400/50 flex items-center justify-center hover:bg-blue-700 active:scale-90 transition-transform z-50 group">
        <i data-lucide="plus" class="w-8 h-8 group-hover:rotate-90 transition-transform duration-300"></i>
    </a>

    <script>
        lucide.createIcons();

        function filterTickets(status) {
            // 1. จัดการปุ่มกด (Active State)
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('bg-gray-900', 'text-white');
                btn.classList.add('bg-white', 'text-gray-600');
            });
            event.target.classList.remove('bg-white', 'text-gray-600');
            event.target.classList.add('bg-gray-900', 'text-white');

            // 2. กรองรายการ
            const cards = document.querySelectorAll('.ticket-card');
            cards.forEach(card => {
                if (status === 'all' || card.dataset.status === status) {
                    card.style.display = 'block';
                    // เพิ่ม Animation ตอนโผล่มาใหม่
                    card.classList.remove('animate-slide-up');
                    void card.offsetWidth; // Trigger reflow
                    card.classList.add('animate-slide-up');
                } else if (status === 'in_progress' && (card.dataset.status === 'assigned' || card.dataset.status === 'in_progress')) {
                    // รวม assigned กับ in_progress ไว้ด้วยกัน
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>