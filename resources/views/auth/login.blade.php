<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Prestige</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        /* Animation Keyframes จำลองจากโค้ด React */
        @keyframes pulse-slow {
            0%, 100% { opacity: 0.1; }
            50% { opacity: 0.3; }
        }
        .animate-pulse-slow {
            animation: pulse-slow 4s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        .fade-in-up {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.8s ease-out forwards;
        }
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        /* Delay classes */
        .delay-100 { animation-delay: 100ms; }
        .delay-200 { animation-delay: 200ms; }
        .delay-300 { animation-delay: 300ms; }
        .delay-500 { animation-delay: 500ms; }
    </style>
</head>
<body class="min-h-screen relative overflow-hidden bg-gradient-to-br from-gray-900 via-blue-950 to-black flex items-center justify-center p-4 font-sans text-slate-300">

    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-blue-500 opacity-10 rounded-full blur-3xl animate-pulse-slow"></div>
        <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-cyan-500 opacity-10 rounded-full blur-3xl animate-pulse-slow" style="animation-delay: 1s;"></div>
        
        <svg class="absolute inset-0 w-full h-full opacity-20" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
                    <path d="M 40 0 L 0 0 0 40" fill="none" stroke="rgba(59, 130, 246, 0.3)" stroke-width="0.5"/>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#grid)"/>
        </svg>
    </div>

    <div class="relative z-10 w-full max-w-md fade-in-up">
        <div class="relative bg-gray-900/80 backdrop-blur-xl rounded-2xl p-8 shadow-2xl border border-cyan-500/30">
            
            <div class="absolute top-0 left-1/2 transform -translate-x-1/2 w-32 h-1 bg-gradient-to-r from-transparent via-cyan-500 to-transparent rounded-full"></div>

            <div class="relative">
                <div class="text-center mb-8 fade-in-up delay-100">
                    <h1 class="text-3xl font-bold text-white mb-2 tracking-wider">Condo Fix</h1>
                    <div class="w-16 h-0.5 bg-gradient-to-r from-cyan-500 to-blue-500 mx-auto mb-4"></div>
                    <p class="text-gray-400 text-sm tracking-widest">LUXURY LIVING</p>
                </div>

                <form action="{{ route('login') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div class="fade-in-up delay-200 group">
                        <label class="block text-gray-400 text-sm mb-2 tracking-wide">Email Address</label>
                        <div class="relative">
                            <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-500 transition-colors group-focus-within:text-cyan-500">
                                <i data-lucide="mail" class="w-5 h-5"></i>
                            </div>
                            <input type="email" name="email" required 
                                class="w-full bg-gray-800/50 text-white pl-12 pr-4 py-3 rounded-lg border border-gray-700 focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/50 transition-all duration-300 backdrop-blur-sm placeholder-gray-600"
                                placeholder="your@email.com">
                            <div class="absolute bottom-0 left-0 h-0.5 bg-gradient-to-r from-cyan-500 to-blue-500 w-0 transition-all duration-300 group-focus-within:w-full"></div>
                        </div>
                        @error('email') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="fade-in-up delay-300 group">
                        <label class="block text-gray-400 text-sm mb-2 tracking-wide">Password</label>
                        <div class="relative">
                            <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-500 transition-colors group-focus-within:text-cyan-500">
                                <i data-lucide="lock" class="w-5 h-5"></i>
                            </div>
                            <input type="password" name="password" id="password" required 
                                class="w-full bg-gray-800/50 text-white pl-12 pr-12 py-3 rounded-lg border border-gray-700 focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/50 transition-all duration-300 backdrop-blur-sm placeholder-gray-600"
                                placeholder="••••••••">
                            
                            <button type="button" onclick="togglePassword()" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-cyan-500 transition-colors">
                                <i data-lucide="eye" id="eyeIcon" class="w-5 h-5"></i>
                            </button>
                            
                            <div class="absolute bottom-0 left-0 h-0.5 bg-gradient-to-r from-cyan-500 to-blue-500 w-0 transition-all duration-300 group-focus-within:w-full"></div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-sm fade-in-up delay-300">
                        <label class="flex items-center text-gray-400 cursor-pointer group">
                            <input type="checkbox" name="remember" class="mr-2 accent-cyan-500 rounded bg-gray-700 border-gray-600">
                            <span class="group-hover:text-cyan-500 transition-colors">Remember me</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-cyan-500 hover:text-cyan-400 transition-colors hover:underline">Forgot password?</a>
                        @endif
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-cyan-600 to-blue-600 text-white py-3 rounded-lg font-semibold tracking-wide transition-all duration-300 hover:from-cyan-500 hover:to-blue-500 hover:shadow-lg hover:shadow-cyan-500/50 transform hover:scale-[1.02] group relative overflow-hidden fade-in-up delay-500">
                        <span class="relative z-10 flex items-center justify-center gap-2">
                            Sign In
                            <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                        </span>
                        <div class="absolute inset-0 bg-white/0 group-hover:bg-white/20 transition-colors"></div>
                    </button>
                </form>

                <div class="relative my-6 fade-in-up delay-500">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-700"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-4 bg-gray-900 text-gray-500">OR</span>
                    </div>
                </div>

                <div class="text-center text-sm text-gray-400 fade-in-up delay-500">
                    Don't have an account? 
                    <a href="#" class="text-cyan-500 hover:text-cyan-400 transition-colors font-semibold hover:underline">
                        Register Now
                    </a>
                </div>
            </div>

            <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-32 h-1 bg-gradient-to-r from-transparent via-blue-500 to-transparent rounded-full"></div>
        </div>
    </div>

    <script>
        // โหลดไอคอน Lucide
        lucide.createIcons();

        // ฟังก์ชันเปิด/ปิดรหัสผ่าน
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                // เปลี่ยนไอคอนเป็น eye-off (ต้องจัดการผ่าน Lucide API หรือเปลี่ยน class ถ้าใช้ font icon)
                // ในที่นี้เราจะปล่อยไว้แบบง่ายๆ
                passwordInput.classList.add('text-cyan-300');
            } else {
                passwordInput.type = 'password';
                passwordInput.classList.remove('text-cyan-300');
            }
        }
    </script>
</body>
</html>