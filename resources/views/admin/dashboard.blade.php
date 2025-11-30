<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Cafe POS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#f6f6f6] min-h-screen p-6">

    {{-- Top Navbar --}}
    <div class="flex justify-between items-center bg-white shadow px-6 py-4 rounded-lg mb-6">
        <h1 class="text-2xl font-bold">☕ Cafe POS - Admin Panel</h1>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="px-4 py-2 bg-red-600 hover:bg-red-500 rounded text-white font-semibold">
                Logout
            </button>
        </form>
    </div>

    {{-- Card Info --}}
    <div class="grid md:grid-cols-2 gap-6 mb-6">
        {{-- Kasir Aktif --}}
        <div class="bg-white shadow rounded-xl p-6">
            <h3 class="text-gray-500 text-sm">Kasir Aktif</h3>
            <h2 class="text-2xl font-bold mt-2">
                {{ $activeKasir ?? 'Tidak ada kasir aktif' }}
            </h2>
        </div>

        {{-- Jumlah Kasir --}}
        <div class="bg-white shadow rounded-xl p-6">
            <h3 class="text-gray-500 text-sm">Jumlah Kasir</h3>
            <h2 class="text-2xl font-bold mt-2">{{ $totalKasir }}</h2>
        </div>
    </div>

    {{-- Grid Menu --}}
    <div class="grid md:grid-cols-3 sm:grid-cols-2 grid-cols-1 gap-6">

        <a href="{{ route('admin.users') }}"
            class="bg-white hover:scale-[1.03] shadow-xl rounded-xl px-6 py-8 cursor-pointer transition">
            <h2 class="text-xl font-bold mb-2">👥 Manajemen User</h2>
            <p class="text-sm text-gray-500">Tambah admin / kasir</p>
        </a>

        <a href="{{ route('admin.menu') }}"
            class="bg-white hover:scale-[1.03] shadow-xl rounded-xl px-6 py-8 cursor-pointer transition">
            <h2 class="text-xl font-bold mb-2">📦 Menu & Produk</h2>
            <p class="text-sm text-gray-500">Tambah / edit menu dan produk</p>
        </a>

        <div class="bg-white opacity-50 shadow-xl rounded-xl px-6 py-8">
            <h2 class="text-xl font-bold mb-2">📊 Laporan Penjualan</h2>
            <p class="text-sm text-gray-500">Segera dibuat</p>
        </div>

    </div>

</body>

</html>