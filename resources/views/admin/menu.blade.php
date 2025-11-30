<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Menu - Admin Cafe POS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen p-6">

    {{-- Top Navbar --}}
    <div class="flex justify-between items-center bg-white shadow px-6 py-4 rounded-lg mb-6">
        <h1 class="text-2xl font-bold">📦 Manajemen Menu</h1>
        <a href="{{ route('admin.dashboard') }}"
            class="px-4 py-2 bg-blue-600 hover:bg-blue-500 rounded text-white font-semibold">
            Dashboard
        </a>
    </div>

    {{-- Pesan sukses --}}
    @if(session('success'))
        <div class="mb-4 bg-green-500 text-white px-4 py-2 rounded text-center">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tombol tambah menu --}}
    <div class="mb-4">
        <button onclick="openModal('addMenuModal')"
            class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
            + Tambah Menu
        </button>
    </div>

    {{-- Tabel Menu --}}
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full table-auto">
            <thead class="bg-gray-200">
                <tr>
                    <th class="px-4 py-2">Gambar</th>
                    <th class="px-4 py-2">Nama</th>
                    <th class="px-4 py-2">Kategori</th>
                    <th class="px-4 py-2">Deskripsi</th>
                    <th class="px-4 py-2">Harga</th>
                    <th class="px-4 py-2">Status</th>
                    <th class="px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($menus as $menu)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-2">
                            @if($menu->image)
                                <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}"
                                    class="w-16 h-16 object-cover rounded">
                            @else
                                <span class="text-gray-400 text-sm">No Image</span>
                            @endif
                        </td>
                        <td class="px-4 py-2">{{ $menu->name }}</td>
                        <td class="px-4 py-2">{{ $menu->category }}</td>
                        <td class="px-4 py-2">{{ $menu->description }}</td>
                        <td class="px-4 py-2">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                        <td class="px-4 py-2">
                            <span
                                class="px-2 py-1 rounded text-white {{ $menu->status === 'tersedia' ? 'bg-green-500' : 'bg-red-500' }}">
                                {{ ucfirst($menu->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-2 space-x-2">
                            <button
                                onclick="openEditModal({{ $menu->id_menu }}, '{{ $menu->name }}', '{{ $menu->category }}', '{{ $menu->description }}', {{ $menu->price }}, '{{ $menu->status }}')"
                                class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded">Edit</button>
                            <form action="{{ route('admin.menu.destroy', $menu->id_menu) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded"
                                    onclick="return confirm('Hapus menu ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Modal Add Menu --}}
    <div id="addMenuModal" class="fixed inset-0 bg-black bg-opacity-50 hidden justify-center items-center">
        <div class="bg-white rounded-lg p-6 w-96">
            <h2 class="text-xl font-bold mb-4">Tambah Menu</h2>
            <form action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data"
                class="space-y-3">
                @csrf
                <input type="text" name="name" placeholder="Nama Menu" class="w-full border px-3 py-2 rounded" required>

                <select name="category" class="w-full border px-3 py-2 rounded" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Food">Food</option>
                    <option value="Drink">Drink</option>
                    <option value="Dessert">Dessert</option>
                </select>

                <textarea name="description" placeholder="Deskripsi" class="w-full border px-3 py-2 rounded"></textarea>
                <input type="number" name="price" placeholder="Harga" class="w-full border px-3 py-2 rounded" required>

                <select name="status" class="w-full border px-3 py-2 rounded" required>
                    <option value="tersedia">Tersedia</option>
                    <option value="habis">Habis</option>
                </select>

                <input type="file" name="image" class="w-full border px-3 py-2 rounded">

                <div class="flex justify-end space-x-2 mt-3">
                    <button type="button" onclick="closeModal('addMenuModal')"
                        class="px-4 py-2 rounded bg-gray-300 hover:bg-gray-400">Batal</button>
                    <button type="submit"
                        class="px-4 py-2 rounded bg-green-500 hover:bg-green-600 text-white">Simpan</button>
                </div>
            </form>
        </div>
    </div>


    {{-- Modal Edit Menu --}}
    <div id="editMenuModal" class="fixed inset-0 bg-black bg-opacity-50 hidden justify-center items-center">
        <div class="bg-white rounded-lg p-6 w-96">
            <h2 class="text-xl font-bold mb-4">Edit Menu</h2>
            <form id="editMenuForm" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                @method('PUT')

                <input type="text" name="name" id="editName" placeholder="Nama Menu"
                    class="w-full border px-3 py-2 rounded" required>

                <select name="category" id="editCategory" class="w-full border px-3 py-2 rounded" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Food">Food</option>
                    <option value="Drink">Drink</option>
                    <option value="Dessert">Dessert</option>
                </select>

                <textarea name="description" id="editDescription" placeholder="Deskripsi"
                    class="w-full border px-3 py-2 rounded"></textarea>
                <input type="number" name="price" id="editPrice" placeholder="Harga"
                    class="w-full border px-3 py-2 rounded" required>

                <select name="status" id="editStatus" class="w-full border px-3 py-2 rounded" required>
                    <option value="tersedia">Tersedia</option>
                    <option value="habis">Habis</option>
                </select>

                <input type="file" name="image" class="w-full border px-3 py-2 rounded">

                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="closeModal('editMenuModal')"
                        class="px-4 py-2 rounded bg-gray-300 hover:bg-gray-400">Batal</button>
                    <button type="submit"
                        class="px-4 py-2 rounded bg-yellow-400 hover:bg-yellow-500 text-white">Update</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Scripts --}}
    <script>
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
            document.getElementById(id).classList.add('flex');
        }

        function closeModal(id) {
            document.getElementById(id).classList.remove('flex');
            document.getElementById(id).classList.add('hidden');
        }

        function openEditModal(id, name, category, description, price, status) {
            openModal('editMenuModal');
            document.getElementById('editName').value = name;
            document.getElementById('editCategory').value = category;
            document.getElementById('editDescription').value = description;
            document.getElementById('editPrice').value = price;
            document.getElementById('editStatus').value = status;
            document.getElementById('editMenuForm').action = `/admin/menu/update/${id}`;
        }
    </script>

</body>

</html>