<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Cafe</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

    <div class="w-full max-w-sm bg-white shadow-lg rounded-xl p-6">
        
        <h2 class="text-2xl font-bold text-center mb-2">Cafe POS Login</h2>
        <p class="text-center text-gray-500 mb-6">Silakan masuk ke akun Anda</p>

        {{-- pesan error login --}}
        @if ($errors->any())
            <div class="mb-4 bg-red-500 text-white text-sm py-2 px-3 rounded-md text-center">
                Email atau Password Salah!
            </div>
        @endif

        {{-- pesan logout --}}
        @if(session('success'))
            <div class="mb-4 bg-green-500 text-white text-sm py-2 px-3 rounded-md text-center">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" required
                       class="w-full border-gray-300 focus:ring-2 focus:ring-orange-400 rounded-md px-3 py-2 outline-none"
                       placeholder="example@cafe.com">
            </div>

            <div>
                <label class="block font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required
                       class="w-full border-gray-300 focus:ring-2 focus:ring-orange-400 rounded-md px-3 py-2 outline-none"
                       placeholder="••••••••">
            </div>

            <button type="submit" 
                class="w-full bg-orange-500 hover:bg-orange-600 transition text-white font-bold py-2 rounded-md">
                Login
            </button>
        </form>

    </div>

</body>
</html>
