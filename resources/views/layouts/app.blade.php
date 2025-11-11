<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - ADC</title>
    @vite('resources/css/app.css')
    <style>
        /* Menggunakan font yang bersih dan modern */
        body {
            font-family: 'Inter', sans-serif;
        }
        /* Style untuk Sidebar Link yang aktif */
        .sidebar-active {
            background-color: #FFEDD5; /* Orange-100 */
            color: #FF6347; /* Warna teks Orange/Coral */
            font-weight: 600;
            border-left: 4px solid #FF6347;
            padding-left: 1rem !important;
        }
        /* Style untuk transisi sidebar */
        .sidebar-transition {
            transition: transform 0.3s ease-in-out;
        }
    </style>
</head>
<body class="bg-gray-100 antialiased">

    <div class="flex h-screen overflow-hidden">

        <aside id="sidebar" class="fixed z-30 top-0 left-0 w-64 h-full bg-white shadow-xl flex flex-col sidebar-transition
            transform translate-x-full md:translate-x-0">

            <div class="p-4 py-6 border-b border-gray-100 flex justify-center items-center">
                <div class="text-3xl font-extrabold text-orange-600">ADC</div>
                <div class="text-xs text-gray-500 ml-1">Debt Collector</div>
            </div>

            <nav class="flex-grow p-4 space-y-2 overflow-y-auto">

                <a href="{{ route('dashboard') }}" class="flex items-center p-3 text-gray-700 rounded-lg hover:bg-gray-100 transition duration-150 {{ (request()->is('dashboard') || request()->is('/')) ? 'sidebar-active' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6m-6 0h-2M9 10v6"></path></svg>
                    DASHBOARD
                </a>

                <details class="group">
                    <summary class="flex items-center p-3 text-gray-700 rounded-lg cursor-pointer hover:bg-gray-100 transition duration-150">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-5a2 2 0 00-2-2h-3v5zM5 15V3.5a1 1 0 011.5-.866l5 2.887a1 1 0 010 1.732l-5 2.887A1 1 0 015 8.5z"></path></svg>
                        DATA MASTER
                        <span class="ml-auto transform transition-transform duration-200 group-open:rotate-90 text-sm">></span>
                    </summary>
                    <ul class="ml-6 space-y-1 mt-1 border-l border-gray-300">
                        <li><a href="{{ route('debitur.index') }}" class="block p-2 text-sm text-gray-600 hover:bg-orange-50 rounded-md transition duration-100">Manajemen Debitur</a></li>
                        <li><a href="{{ route('utang.index') }}" class="block p-2 text-sm text-gray-600 hover:bg-orange-50 rounded-md transition duration-100">Data Utang</a></li>
                    </ul>
                </details>

                <details class="group">
                    <summary class="flex items-center p-3 text-gray-700 rounded-lg cursor-pointer hover:bg-gray-100 transition duration-150">
                         <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37a1.724 1.724 0 002.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        OTOMATISASI
                        <span class="ml-auto transform transition-transform duration-200 group-open:rotate-90 text-sm">></span>
                    </summary>
                    <ul class="ml-6 space-y-1 mt-1 border-l border-gray-300">
                        <li><a href="{{ route('template.index') }}" class="block p-2 text-sm text-gray-600 hover:bg-orange-50 rounded-md transition duration-100">Template Pesan</a></li>
                        <li><a href="{{ route('manual.form') }}" class="block p-2 text-sm text-gray-600 hover:bg-orange-50 rounded-md transition duration-100">Kirim Manual</a></li>
                        <li><a href="{{ route('setting.schedule.index') }}" class="block p-2 text-sm text-gray-600 hover:bg-orange-50 rounded-md transition duration-100">Pengaturan Jadwal</a></li>
                    </ul>
                </details>

                <a href="{{ route('log.index') }}" class="flex items-center p-3 text-gray-700 rounded-lg hover:bg-gray-100 transition duration-150">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l2-2m-2 15l-2-2m2 2l-2 2m7-14v13m-2-4h4m-2 4h-2M18 19V6l2-2m-2 15l-2-2m2 2l-2 2"></path></svg>
                    LOG & LAPORAN
                </a>

            </nav>
        </aside>

        <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-20 hidden md:hidden" onclick="toggleSidebar()"></div>

        <div class="flex-1 flex flex-col overflow-hidden md:pl-64">

            <header class="flex items-center justify-between bg-white p-4 shadow-md sticky top-0 z-10 border-b border-gray-200">

                <div class="flex items-center">
                    <button id="hamburger-button" class="md:hidden p-1 text-gray-600 hover:text-gray-900 mr-2" onclick="toggleSidebar()">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                    </button>

                    <span class="text-xl font-extrabold text-orange-600 md:hidden mr-1">ADC</span>
                    <span class="text-xs text-gray-500 md:hidden">Debt Collector</span>

                    <h1 class="text-xl font-semibold text-gray-800 hidden md:block ml-4">
                        Automatic Debt Collector Dashboard
                    </h1>
                </div>

                <div class="flex items-center space-x-4 text-sm">
                    <span class="text-gray-500 hidden sm:inline" id="realTime"></span>

                    <div class="flex items-center space-x-2">
                        <span class="font-medium text-gray-700 hidden sm:inline">Administrator</span>
                        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                           class="px-3 py-1 bg-red-500 text-white rounded-lg hover:bg-red-600 transition duration-200">LOGOUT</a>

                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6 md:p-8">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        // Logic Waktu Real-Time
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            const dateString = now.toLocaleDateString('id-ID', { year: 'numeric', month: 'short', day: 'numeric' });
            document.getElementById('realTime').textContent = dateString + ' ' + timeString;
        }
        setInterval(updateTime, 1000);
        updateTime();

        // Logic Hamburger Menu (Sidebar)
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');

        function toggleSidebar() {
            sidebar.classList.toggle('translate-x-full');
            sidebar.classList.toggle('translate-x-0');
            overlay.classList.toggle('hidden');
        }

        // Sembunyikan sidebar dan overlay saat beralih ke desktop
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 768) { // 768px adalah breakpoint md: di Tailwind
                sidebar.classList.remove('translate-x-full', 'translate-x-0');
                overlay.classList.add('hidden');
            }
        });

    </script>

    @if (session('success') || session('error'))
    <div id="flash-message" class="fixed bottom-4 right-4 z-50 transition-transform duration-500 ease-out transform translate-y-0">
        <div class="flex items-center p-4 rounded-lg shadow-xl
            {{ session('success') ? 'bg-green-500' : 'bg-red-500' }} text-white">
            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ session('success') ? 'M5 13l4 4L19 7' : 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z' }}"></path></svg>
            <span>{{ session('success') ?? session('error') }}</span>
            <button onclick="document.getElementById('flash-message').classList.add('translate-y-full', 'opacity-0')" class="ml-4 text-white opacity-70 hover:opacity-100">
                &times;
            </button>
        </div>
    </div>
    <script>
        // Sembunyikan notifikasi setelah 5 detik
        setTimeout(() => {
            const fm = document.getElementById('flash-message');
            if(fm) fm.classList.add('translate-y-full', 'opacity-0');
        }, 5000);
    </script>
    @endif

</body>
</html>
