<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - ADC</title>
    @vite('resources/css/app.css')

    <style>
        .bg-orange-gradient {
            background: linear-gradient(180deg, #FF7F50, #FF6347);
        }
        .min-h-screen {
            min-height: 100vh;
        }
        body {
            font-family: ui-sans-serif, system-ui, sans-serif;
        }
        .login-box {
            border-radius: 1.5rem;
        }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">

    <div class="flex bg-white shadow-2xl login-box overflow-hidden w-full max-w-4xl">

        <div class="w-full md:w-2/3 p-8 sm:p-12">

            <div class="flex flex-col items-start mb-10">

                <span class="text-3xl font-extrabold text-gray-800">
                    <span class="text-orange-600">ADC</span>
                    <span class="text-sm ml-2 text-gray-500">(Automatic Debt Collector)</span>
                </span>

                <div class="my-4 p-2 bg-orange-100 rounded-lg border border-orange-200">
                    <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c1.657 0 3 .895 3 2s-1.343 2-3 2-3 .895-3 2c0 1.105 1.343 2 3 2m0-8V6m0 10v-2"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19c-4.418 0-8-1.79-8-4s3.582-4 8-4 8 1.79 8 4-3.582 4-8 4z"></path>
                    </svg>
                </div>

                <h2 class="text-2xl font-semibold text-gray-700 mt-2">Welcome to Automatic Debt Collector</h2>
            </div>

            <form method="POST" action="{{ route('login.post') }}" id="loginForm">
                @csrf

                <div class="mb-5">
                    <label for="username" class="sr-only">User Name</label>
                    <input type="text" name="username" id="username" placeholder="User Name" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500 @error('username') border-red-500 @enderror">
                    @error('username')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-8">
                    <label for="password" class="sr-only">Password</label>
                    <input type="password" name="password" id="password" placeholder="Password" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500 @error('password') border-red-500 @enderror">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" id="loginButton"
                        class="w-full bg-orange-700 hover:bg-orange-800 text-white font-semibold py-3 rounded-lg shadow-md transition duration-200">
                    LOGIN
                </button>
            </form>

            <div class="text-center mt-4">
                <a href="#" class="text-sm text-orange-500 hover:text-orange-600">Forgot Password?</a>
            </div>
        </div>

        <div class="hidden md:block md:w-1/3 bg-orange-gradient p-6 flex flex-col justify-center items-center text-white text-center">
            <div class="bg-white p-6 rounded-xl shadow-lg transform transition duration-500 hover:scale-[1.02] cursor-pointer">
                 <svg class="w-12 h-12 text-orange-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                 </svg>
                <h3 class="font-bold text-lg mt-2 text-gray-800">Otomatisasi Penagihan</h3>
                <p class="text-sm text-gray-600 mb-4">Kirim pengingat utang ke WhatsApp debitur secara terjadwal dan otomatis.</p>
                <button class="text-orange-500 border border-orange-500 px-4 py-2 rounded-lg text-sm bg-white hover:bg-orange-50 transition duration-200">Pelajari Fitur</button>
            </div>
        </div>
    </div>

    <div id="loadingModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-75 flex items-center justify-center z-50">
        <div class="bg-white p-6 rounded-lg shadow-xl text-center w-80">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-orange-500 mx-auto mb-4"></div>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Memproses Login...</h3>
            <p class="text-sm text-gray-600">Proses Login sedang dijalankan. Harap tunggu sebentar.</p>
        </div>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', function(event) {
            document.getElementById('loadingModal').classList.remove('hidden');
        });
    </script>
</body>
</html>
