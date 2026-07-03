<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - GrainFarm</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-[#f2f8f0] min-h-screen flex">

    <div class="hidden lg:flex w-1/2 bg-[#427137] rounded-br-[200px] p-12 flex-col justify-between relative overflow-hidden">
        <h1 class="text-white text-5xl font-bold leading-tight z-100">Hello!<br>Welcome Back!</h1>
        
        <div class="flex-grow flex items-end justify-center z-50 pb-0">
            <img src="{{ asset('img/farmer-login.png') }}" alt="Petani Menanam" class="w-200 max-w-lg object-contain translate-y-20">
        </div>
    </div>

    <div class="w-full lg:w-1/2 flex flex-col items-center justify-center p-6 relative">
        
        <div class="mb-6 flex flex-col items-center">
            <img src="{{ asset('img/logo.jpg') }}" alt="Logo" class="w-28 h-28 mix-blend-multiply mb-2">
        </div>

        <div class="bg-white rounded-[40px] shadow-2xl p-10 w-full max-w-sm border border-gray-100">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-6 text-sm text-center">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-6 text-sm text-center">
                    {{ $errors->first() }}
                </div>
            @endif
            <h2 class="text-3xl font-bold text-center mb-8">Login</h2>

            <form action="/login-proses" method="POST" class="space-y-5">
                @csrf
                
                <div class="relative">
                    <input type="text" name="email" placeholder="Email" required class="w-full px-5 py-3 rounded-full bg-gray-50 border-none focus:ring-2 focus:ring-green-500 outline-none">
                    <span class="absolute right-4 top-3.5 text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </span>
                </div>

                <div class="relative">
                    <input type="password" name="password" placeholder="Password" required class="w-full px-5 py-3 rounded-full bg-gray-50 border-none focus:ring-2 focus:ring-green-500 outline-none">
                    <span class="absolute right-4 top-3.5 text-gray-400 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    </span>
                </div>

                <button type="submit" class="w-full bg-[#5c884c] hover:bg-[#4a723d] text-white font-semibold py-3 mt-4 rounded-full transition duration-300 shadow-md">
                    Login
                </button>
            </form>

            <div class="text-center mt-6">
                <a href="#" class="text-sm text-gray-400 hover:text-gray-600 transition">Forgot Username Password?</a>
            </div>
            
            <div class="text-center mt-8">
                <p class="text-sm text-gray-600">
                    Don't have an account? <a href="/register" class="text-green-700 font-semibold hover:underline">Register</a>
                </p>
            </div>
        </div>
    </div>

</body>
</html>