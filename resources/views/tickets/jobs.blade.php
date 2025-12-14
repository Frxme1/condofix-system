<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>งานของฉัน - CondoFix (Technician)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Sarabun', sans-serif; -webkit-tap-highlight-color: transparent; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        
        @keyframes slide-up {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .animate-slide-up { animation: slide-up 0.5s ease-out forwards; }

        @keyframes pulse-border {
            0%, 100% { border-color: rgba(239, 68, 68, 0.5); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.2); }
            50% { border-color: rgba(239, 68, 68, 1); box-shadow: 0 0 10px 0 rgba(239, 68, 68, 0.3); }
        }
        .urgent-card { animation: pulse-border 2s infinite; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen pb-24">

    <div class="fixed top-0 left-0 right-0 bg-gradient-to-r from-gray-800 to-gray-900 text-white shadow-xl z-30 px-5 py-6 rounded-b-3xl">
        <div class="flex items-center justify-between mb-4">
            <div>
                <div class="text-xs opacity-80 font-medium tracking-wide text-orange-400">TECHNICIAN MODE</div>
                <div class="text-2xl font-bold flex items-center gap-2">
                    งานของฉัน 
                    <span class="bg-orange-500 text-white text-xs px-2 py-0.5 rounded-full">{{ $jobs->count() }}</span>
                </div>
            </div>
            <div class="ml-4 flex items-center gap-3 border-l pl-4 border-white/20">
                    <span class="hidden md:inline text-xs md:text-sm opacity-90">
                        ช่าง {{ Auth::user()->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="bg-white/20 p-2 rounded-full hover:bg-white/30 transition shadow-lg" title="ออกจากระบบ">
                            <i data-lucide="power" class="w-6 h-6 text-white"></i>
                        </button>
                    </form>
                </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-3 flex items-center justify-between">
                <div>
                    <div class="text-xs opacity-75">งานใหม่ (รอรับ)</div>
                    <div class="text-2xl font-bold text-blue-300">{{ $jobs->where('status', 'assigned')->count() }}</div>
                </div>
                <div class="bg-blue-500/20 p-2 rounded-lg">
                    <i data-lucide="bell" class="w-5 h-5 text-blue-300"></i>
                </div>
            </div>
            <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-3 flex items-center justify-between">
                <div>
                    <div class="text-xs opacity-75">กำลังซ่อม</div>
                    <div class="text-2xl font-bold text-orange-300">{{ $jobs->where('status', 'in_progress')->count() }}</div>
                </div>
                <div class="bg-orange-500/20 p-2 rounded-lg">
                    <i data-lucide="wrench" class="w-5 h-5 text-orange-300"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="pt-56 px-4">
        
        <div class="flex space-x-2 overflow-x-auto no-scrollbar pb-4 mb-2 sticky top-[200px] z-20 bg-gray-100/95 backdrop-blur-sm py-2">
            <button onclick="filterJobs('all')" class="filter-btn active bg-gray-900 text-white px-4 py-2 rounded-xl text-sm font-bold shadow-md transition-all flex-shrink-0">
                ทั้งหมด
            </button>
            <button onclick="filterJobs('assigned')" class="filter-btn bg-white text-gray-600 px-4 py-2 rounded-xl text-sm font-bold shadow-sm transition-all border border-gray-200 flex-shrink-0">
                🔔 งานใหม่
            </button>
            <button onclick="filterJobs('in_progress')" class="filter-btn bg-white text-gray-600 px-4 py-2 rounded-xl text-sm font-bold shadow-sm transition-all border border-gray-200 flex-shrink-0">
                🚧 กำลังทำ
            </button>
            <button onclick="filterJobs('verify')" class="filter-btn bg-white text-gray-600 px-4 py-2 rounded-xl text-sm font-bold shadow-sm transition-all border border-gray-200 flex-shrink-0">
                ✅ รอตรวจ
            </button>
        </div>

        <div class="space-y-4 pb-10" id="jobList">
            @forelse($jobs as $index => $job)
            <div class="job-card group bg-white p-5 rounded-3xl shadow-sm border border-gray-100 relative overflow-hidden animate-slide-up
                 {{ ($job->priority == 'critical' || $job->priority == 'high') ? 'urgent-card border-l-4 border-l-red-500' : '' }}" 
                 style="animation-delay: {{ $index * 100 }}ms"
                 data-status="{{ $job->status }}">
                
                @if($job->priority == 'critical')
                    <div class="absolute top-0 right-0 bg-red-500 text-white text-[10px] font-bold px-3 py-1 rounded-bl-xl shadow-sm">
                        🔥 ด่วนวิกฤต
                    </div>
                @elseif($job->priority == 'high')
                    <div class="absolute top-0 right-0 bg-orange-500 text-white text-[10px] font-bold px-3 py-1 rounded-bl-xl shadow-sm">
                        🔴 ด่วนมาก
                    </div>
                @endif

                <div class="flex items-start mb-3 mt-1">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-2xl shadow-inner mr-3 flex-shrink-0
                        {{ $job->category->name == 'ประปา' ? 'bg-blue-50' : ($job->category->name == 'ไฟฟ้า' ? 'bg-yellow-50' : 'bg-gray-50') }}">
                        @if($job->category->name == 'ประปา') 💧
                        @elseif($job->category->name == 'ไฟฟ้า') ⚡
                        @elseif(str_contains($job->category->name, 'แอร์')) ❄️
                        @else 🔧 @endif
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-0.5">
                            {{ $job->category->name }} • ห้อง {{ $job->requester->room_number ?? 'N/A' }}
                        </div>
                        <h3 class="font-bold text-gray-900 text-lg leading-tight line-clamp-1">{{ $job->title }}</h3>
                        <div class="text-xs text-gray-400 mt-1">
                            {{ $job->created_at->diffForHumans() }}
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-xl p-3 flex items-center justify-between border border-gray-100">
                    <div>
                        <div class="text-[10px] text-gray-400 font-bold uppercase mb-1">สถานะปัจจุบัน</div>
                        <span class="inline-flex items-center px-2 py-1 rounded text-xs font-bold
                            @if($job->status == 'assigned') bg-blue-100 text-blue-700
                            @elseif($job->status == 'in_progress') bg-orange-100 text-orange-700
                            @elseif($job->status == 'verify') bg-purple-100 text-purple-700 @endif">
                            
                            @if($job->status == 'assigned') 🔔 รอรับงาน
                            @elseif($job->status == 'in_progress') 🚧 กำลังซ่อม
                            @elseif($job->status == 'verify') 🕵️ รอตรวจ @endif
                        </span>
                    </div>

                    @if($job->status == 'assigned')
                        <form action="{{ route('tickets.updateStatus', $job->id) }}" method="POST">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="in_progress">
                            <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-bold shadow-md shadow-blue-200 active:scale-95 transition-all flex items-center">
                                <i data-lucide="play" class="w-4 h-4 mr-1"></i> เริ่มงาน
                            </button>
                        </form>
                    @elseif($job->status == 'in_progress')
                        <form action="{{ route('tickets.updateStatus', $job->id) }}" method="POST">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="verify">
                            <button class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg text-sm font-bold shadow-md shadow-orange-200 active:scale-95 transition-all flex items-center">
                                <i data-lucide="check-square" class="w-4 h-4 mr-1"></i> ส่งงาน
                            </button>
                        </form>
                    @else
                        <a href="{{ route('tickets.show', $job->id) }}" class="text-gray-400 hover:text-gray-600">
                            <i data-lucide="chevron-right" class="w-6 h-6"></i>
                        </a>
                    @endif
                </div>

                <a href="{{ route('tickets.show', $job->id) }}" class="absolute inset-0 z-0"></a>
                <style> form, button { position: relative; z-index: 10; } </style>
            </div>
            @empty
            <div class="text-center py-20 opacity-60">
                <div class="bg-white p-6 rounded-full inline-block mb-4 shadow-sm">
                    <i data-lucide="coffee" class="w-12 h-12 text-gray-300"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-600">ว่างงานครับพี่ช่าง!</h3>
                <p class="text-gray-400 text-sm">ยังไม่มีงานเข้ามาในระบบ</p>
            </div>
            @endforelse
        </div>
    </div>

    <script>
        lucide.createIcons();

        function filterJobs(status) {
            // 1. จัดการปุ่ม
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('bg-gray-900', 'text-white');
                btn.classList.add('bg-white', 'text-gray-600');
            });
            event.target.classList.remove('bg-white', 'text-gray-600');
            event.target.classList.add('bg-gray-900', 'text-white');

            // 2. กรองการ์ด
            const cards = document.querySelectorAll('.job-card');
            cards.forEach(card => {
                if (status === 'all' || card.dataset.status === status) {
                    card.style.display = 'block';
                    card.classList.remove('animate-slide-up');
                    void card.offsetWidth; 
                    card.classList.add('animate-slide-up');
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>