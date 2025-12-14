<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบแจ้งซ่อมออนไลน์</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100 text-gray-800 flex flex-col min-h-screen">

    <nav
        class="{{ Auth::user()->role == 'admin' ? 'bg-gray-800' : 'bg-blue-600' }} text-white p-4 shadow-lg sticky top-0 z-50 transition-colors duration-300">
        <div class="container mx-auto flex justify-between items-center">

            <a href="{{ Auth::user()->role == 'admin' ? route('admin.dashboard') : route('dashboard') }}"
                class="font-bold text-xl flex items-center gap-2 hover:text-gray-200 transition">
                @if(Auth::user()->role == 'admin')
                    ⚙️ Admin Console
                @else
                    🛠️ CondoFix
                @endif
            </a>

            <div class="flex items-center space-x-1 md:space-x-4">

                @if(Auth::user()->role == 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                        class="px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-900' : '' }}">
                        📊 ภาพรวม
                    </a>
                    <a href="{{ route('users.index') }}"
                        class="px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('users.*') ? 'bg-gray-900' : '' }}">
                        👥 จัดการคน
                    </a>
                    <a href="{{ route('categories.index') }}"
                        class="px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('categories.*') ? 'bg-gray-900' : '' }}">
                        📂 หมวดหมู่
                    </a>

                @elseif(Auth::user()->role == 'technician')
                    <a href="{{ route('tickets.jobs') }}"
                        class="px-3 py-2 rounded-md text-sm font-medium hover:bg-blue-700 {{ request()->routeIs('tickets.jobs') ? 'bg-blue-800' : '' }}">
                        🧰 งานของฉัน
                    </a>

                @else
                    <a href="{{ route('tickets.index') }}"
                        class="px-3 py-2 rounded-md text-sm font-medium hover:bg-blue-700 {{ request()->routeIs('tickets.index') ? 'bg-blue-800' : '' }}">
                        📋 ประวัติแจ้งซ่อม
                    </a>
                    <a href="{{ route('tickets.create') }}"
                        class="bg-white text-blue-600 px-4 py-2 rounded-full text-sm font-bold hover:bg-blue-50 shadow-sm transition transform hover:scale-105">
                        + แจ้งซ่อมใหม่
                    </a>
                @endif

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
        </div>
    </nav>

    <main class="container mx-auto p-4 py-6 flex-grow">
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded shadow-sm">
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded shadow-sm">
                <p>{{ session('error') }}</p>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-gray-800 text-gray-400 text-center py-4 text-sm mt-auto">
        &copy; {{ date('Y') }} CondoFix System. All rights reserved.
    </footer>

</body>

</html>