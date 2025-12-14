<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แจ้งซ่อมใหม่ - CondoFix</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Sarabun', sans-serif; -webkit-tap-highlight-color: transparent; }
        
        /* Animation Classes */
        @keyframes bounce-slow {
            0%, 100% { transform: translateY(-5%); }
            50% { transform: translateY(5%); }
        }
        .animate-bounce-slow { animation: bounce-slow 2s infinite; }
        
        @keyframes pulse-red {
            0%, 100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
            70% { box-shadow: 0 0 0 15px rgba(239, 68, 68, 0); }
        }
        .animate-pulse-red { animation: pulse-red 2s infinite; }

        @keyframes wave {
            0%, 100% { height: 10px; }
            50% { height: 30px; }
        }
        .voice-bar { animation: wave 1s ease-in-out infinite; }
        
        /* Hide Scrollbar */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen pb-32">

    <div class="fixed top-0 left-0 right-0 bg-gradient-to-r from-blue-600 to-indigo-700 text-white shadow-xl z-30 px-5 py-4 rounded-b-3xl">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center">
                <a href="{{ route('tickets.index') }}" class="mr-3 bg-white/20 p-2 rounded-full hover:bg-white/30 transition">
                    <i data-lucide="arrow-left" class="w-6 h-6"></i>
                </a>
                <div>
                    <div class="text-xs opacity-80 font-medium tracking-wide">LOCATION DETECTED</div>
                    <div class="text-xl font-bold flex items-center gap-1">
                        อาคาร A <span class="bg-blue-500/50 px-2 py-0.5 rounded text-xs">GPS</span>
                    </div>
                </div>
            </div>
            <div class="flex items-center text-xs font-medium bg-black/20 px-3 py-1 rounded-full">
                <i data-lucide="cloud" class="w-3 h-3 mr-1"></i>
                Saved
            </div>
        </div>
        
        <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-xl px-4 py-3 flex items-center justify-between">
            <div class="flex items-center">
                <i data-lucide="map-pin" class="w-5 h-5 mr-3 text-blue-200"></i>
                <span class="text-lg font-bold">ห้อง {{ Auth::user()->room_number ?? 'ไม่ระบุ' }}</span>
            </div>
            <div class="text-sm opacity-80">{{ Auth::user()->name }}</div>
        </div>
    </div>

    <form action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data" id="repairForm" class="pt-40 px-5">
        @csrf
        
        <div id="emergencyCard" class="mb-6 p-5 rounded-3xl bg-white shadow-md transition-all duration-300 border-2 border-transparent">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div id="emergencyIconBg" class="bg-red-100 p-3 rounded-full mr-4 transition-colors">
                        <i data-lucide="alert-triangle" id="emergencyIcon" class="w-8 h-8 text-red-500 transition-colors"></i>
                    </div>
                    <div>
                        <div id="emergencyTitle" class="text-xl font-bold text-gray-800 transition-colors">แจ้งเหตุฉุกเฉิน</div>
                        <div id="emergencyDesc" class="text-xs text-gray-500">ท่อแตก, ไฟไหม้, ไฟรั่ว</div>
                    </div>
                </div>
                
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="priority" value="critical" id="emergencyToggle" class="sr-only peer">
                    <div class="w-16 h-9 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-8 after:w-8 after:transition-all peer-checked:bg-red-500 shadow-inner"></div>
                </label>
            </div>
            <div id="emergencyAlert" class="hidden mt-4 bg-red-500/10 p-3 rounded-xl border border-red-500/20 flex items-center animate-pulse">
                <i data-lucide="siren" class="w-5 h-5 text-red-600 mr-2"></i>
                <span class="text-red-700 font-bold text-sm">ทีมช่างจะเข้าดำเนินการทันที!</span>
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2 ml-1">เรื่องที่แจ้ง</label>
            <input type="text" name="title" required 
                class="w-full px-5 py-4 rounded-2xl bg-white border-none shadow-sm text-lg focus:ring-2 focus:ring-blue-500 outline-none" 
                placeholder="เช่น ก๊อกน้ำรั่ว, ไฟดับ">
        </div>

        <div class="mb-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4 ml-1">เลือกหมวดหมู่</h2>
            <div class="grid grid-cols-2 gap-4">
                @foreach($categories as $category)
                <label class="cursor-pointer relative">
                    <input type="radio" name="category_id" value="{{ $category->id }}" class="peer sr-only" required>
                    <div class="p-4 rounded-2xl bg-white shadow-sm border-2 border-transparent peer-checked:border-blue-500 peer-checked:bg-blue-50 transition-all duration-200 active:scale-95 h-full flex flex-col items-center justify-center text-center">
                        <div class="w-14 h-14 rounded-full mb-3 flex items-center justify-center text-2xl
                            {{ $loop->index % 4 == 0 ? 'bg-blue-100 text-blue-600' : '' }}
                            {{ $loop->index % 4 == 1 ? 'bg-yellow-100 text-yellow-600' : '' }}
                            {{ $loop->index % 4 == 2 ? 'bg-cyan-100 text-cyan-600' : '' }}
                            {{ $loop->index % 4 == 3 ? 'bg-purple-100 text-purple-600' : '' }}
                        ">
                            @if($category->name == 'ประปา') 💧
                            @elseif($category->name == 'ไฟฟ้า') ⚡
                            @elseif(str_contains($category->name, 'แอร์')) ❄️
                            @else 🔧
                            @endif
                        </div>
                        <span class="font-bold text-gray-700 peer-checked:text-blue-700">{{ $category->name }}</span>
                    </div>
                    <div class="absolute top-3 right-3 opacity-0 peer-checked:opacity-100 transition-opacity">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-blue-500 fill-blue-100"></i>
                    </div>
                </label>
                @endforeach
            </div>
        </div>

        <div class="mb-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4 ml-1">รายละเอียด</h2>
            <div class="bg-white rounded-3xl shadow-sm overflow-hidden p-1">
                <textarea name="description" rows="4" required
                    class="w-full p-5 text-lg border-none focus:ring-0 resize-none placeholder-gray-400"
                    placeholder="อธิบายปัญหาที่พบเพิ่มเติม..."></textarea>
                
                <div class="border-t border-gray-100 bg-gray-50 p-2 flex items-center">
                    <button type="button" id="voiceBtn" class="flex-1 py-3 flex items-center justify-center rounded-xl transition-all hover:bg-gray-200 active:bg-red-50">
                        <div id="micIcon" class="text-gray-500">
                            <i data-lucide="mic" class="w-6 h-6"></i>
                        </div>
                        <div id="voiceWave" class="hidden flex items-end gap-1 h-6 ml-2">
                            <div class="w-1 bg-red-500 rounded-full voice-bar" style="animation-duration: 0.5s"></div>
                            <div class="w-1 bg-red-500 rounded-full voice-bar" style="animation-duration: 0.7s"></div>
                            <div class="w-1 bg-red-500 rounded-full voice-bar" style="animation-duration: 0.4s"></div>
                            <div class="w-1 bg-red-500 rounded-full voice-bar" style="animation-duration: 0.6s"></div>
                        </div>
                        <span id="voiceText" class="ml-2 font-semibold text-gray-600">กดเพื่อพูด (จำลอง)</span>
                    </button>
                </div>
            </div>
        </div>

        <div class="mb-8">
            <h2 class="text-lg font-bold text-gray-800 mb-4 ml-1">รูปถ่ายหน้างาน</h2>
            <input type="file" name="image" id="fileInput" accept="image/*" class="hidden" onchange="previewImage(event)">
            
            <div id="uploadArea">
                <button type="button" onclick="document.getElementById('fileInput').click()" 
                    class="w-full bg-blue-600 text-white p-6 rounded-3xl shadow-lg shadow-blue-200 flex flex-col items-center justify-center active:scale-95 transition-transform hover:bg-blue-700">
                    <i data-lucide="camera" class="w-8 h-8 mb-2"></i>
                    <span class="text-lg font-bold">ถ่ายรูป / เลือกรูป</span>
                </button>
            </div>

            <div id="previewContainer" class="hidden mt-4 relative group">
                <img id="imagePreview" src="#" alt="Preview" class="w-full h-48 object-cover rounded-3xl shadow-md border-4 border-white">
                <button type="button" onclick="removeImage()" class="absolute top-3 right-3 bg-red-500 text-white p-2 rounded-full shadow-lg hover:bg-red-600 transition">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        </div>

        <div class="fixed bottom-0 left-0 right-0 p-5 bg-gradient-to-t from-white via-white to-transparent pb-8">
            <button type="submit" id="submitBtn" class="w-full bg-gray-900 text-white p-5 rounded-2xl text-xl font-bold shadow-2xl flex items-center justify-center gap-3 active:scale-95 transition-all">
                <span>ส่งเรื่องแจ้งซ่อม</span>
                <i data-lucide="send" class="w-6 h-6"></i>
            </button>
        </div>

    </form>

    <script>
        // 1. โหลดไอคอน
        lucide.createIcons();

        // 2. Logic ปุ่มฉุกเฉิน (Emergency Toggle)
        const toggle = document.getElementById('emergencyToggle');
        const card = document.getElementById('emergencyCard');
        const icon = document.getElementById('emergencyIcon');
        const iconBg = document.getElementById('emergencyIconBg');
        const alertBox = document.getElementById('emergencyAlert');

        toggle.addEventListener('change', function() {
            if(this.checked) {
                // เปิดโหมดฉุกเฉิน
                card.classList.add('bg-red-50', 'border-red-200', 'animate-pulse-red');
                icon.classList.remove('text-red-500');
                icon.classList.add('text-white');
                iconBg.classList.remove('bg-red-100');
                iconBg.classList.add('bg-red-500');
                alertBox.classList.remove('hidden');
            } else {
                // ปิดโหมด
                card.classList.remove('bg-red-50', 'border-red-200', 'animate-pulse-red');
                icon.classList.add('text-red-500');
                icon.classList.remove('text-white');
                iconBg.classList.add('bg-red-100');
                iconBg.classList.remove('bg-red-500');
                alertBox.classList.add('hidden');
            }
        });

        // 3. Logic แสดงรูปภาพ (Image Preview)
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function(){
                const output = document.getElementById('imagePreview');
                output.src = reader.result;
                document.getElementById('previewContainer').classList.remove('hidden');
                document.getElementById('uploadArea').classList.add('hidden');
            };
            reader.readAsDataURL(event.target.files[0]);
        }

        function removeImage() {
            document.getElementById('fileInput').value = "";
            document.getElementById('previewContainer').classList.add('hidden');
            document.getElementById('uploadArea').classList.remove('hidden');
        }

        // 4. Logic ปุ่มอัดเสียง (จำลอง Animation)
        const voiceBtn = document.getElementById('voiceBtn');
        const wave = document.getElementById('voiceWave');
        const micIcon = document.getElementById('micIcon');
        const voiceText = document.getElementById('voiceText');
        let isRecording = false;

        voiceBtn.addEventListener('click', function() {
            if(!isRecording) {
                isRecording = true;
                wave.classList.remove('hidden');
                micIcon.classList.add('text-red-500');
                voiceText.innerText = "กำลังฟัง...";
                voiceText.classList.add('text-red-500');
                
                // จำลองหยุดอัดอัตโนมัติ 3 วิ
                setTimeout(() => {
                    document.querySelector('textarea').value += " (ข้อความเสียง: ท่อน้ำรั่วใต้ซิงค์ครัว)";
                    voiceBtn.click(); // หยุดอัด
                }, 2000);
            } else {
                isRecording = false;
                wave.classList.add('hidden');
                micIcon.classList.remove('text-red-500');
                voiceText.innerText = "กดเพื่อพูด (จำลอง)";
                voiceText.classList.remove('text-red-500');
            }
        });
    </script>
</body>
</html>