<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User - Admin Cafe POS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">

    {{-- Top Navbar --}}
    <div class="flex justify-between items-center bg-white shadow px-6 py-4 rounded-lg mb-6">
        <h1 class="text-2xl font-bold">👥 Manajemen User</h1>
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

    {{-- Tombol tambah user --}}
    <div class="mb-4">
        <button onclick="openModal('addUserModal')"
                class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
            + Tambah User
        </button>
    </div>

    {{-- Tabel User --}}
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full table-auto">
            <thead class="bg-gray-200">
                <tr>
                    <th class="px-4 py-2">Nama</th>
                    <th class="px-4 py-2">Email</th>
                    <th class="px-4 py-2">Role</th>
                    <th class="px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-2">{{ $user->name }}</td>
                    <td class="px-4 py-2">{{ $user->email }}</td>
                    <td class="px-4 py-2 uppercase">{{ $user->role }}</td>
                    <td class="px-4 py-2 space-x-2">
                        <button onclick="openEditModal({{ $user->id }}, '{{ $user->name }}', '{{ $user->email }}', '{{ $user->role }}')"
                                class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded">Edit</button>
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded"
                                    onclick="return confirm('Hapus user ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Modal Add User --}}
    <div id="addUserModal" class="fixed inset-0 bg-black bg-opacity-50 hidden justify-center items-center">
        <div class="bg-white rounded-lg p-6 w-96">
            <h2 class="text-xl font-bold mb-4">Tambah User</h2>
            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-3">
                @csrf
                <input type="text" name="name" placeholder="Nama" class="w-full border px-3 py-2 rounded" required>
                <input type="email" name="email" placeholder="Email" class="w-full border px-3 py-2 rounded" required>
                <select name="role" class="w-full border px-3 py-2 rounded" required>
                    <option value="admin">Admin</option>
                    <option value="kasir">Kasir</option>
                </select>
                <input type="password" name="password" placeholder="Password" class="w-full border px-3 py-2 rounded" required>
                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="closeModal('addUserModal')" class="px-4 py-2 rounded bg-gray-300 hover:bg-gray-400">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded bg-green-500 hover:bg-green-600 text-white">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit User --}}
    <div id="editUserModal" class="fixed inset-0 bg-black bg-opacity-50 hidden justify-center items-center">
        <div class="bg-white rounded-lg p-6 w-96">
            <h2 class="text-xl font-bold mb-4">Edit User</h2>
            <form id="editUserForm" method="POST" class="space-y-3">
                @csrf
                @method('PUT')
                <input type="text" name="name" id="editName" placeholder="Nama" class="w-full border px-3 py-2 rounded" required>
                <input type="email" name="email" id="editEmail" placeholder="Email" class="w-full border px-3 py-2 rounded" required>
                <select name="role" id="editRole" class="w-full border px-3 py-2 rounded" required>
                    <option value="admin">Admin</option>
                    <option value="kasir">Kasir</option>
                </select>
                <input type="password" name="password" placeholder="Password (kosongkan jika tidak ganti)" class="w-full border px-3 py-2 rounded">
                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="closeModal('editUserModal')" class="px-4 py-2 rounded bg-gray-300 hover:bg-gray-400">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded bg-yellow-400 hover:bg-yellow-500 text-white">Update</button>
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

        function openEditModal(id, name, email, role) {
            openModal('editUserModal');
            document.getElementById('editName').value = name;
            document.getElementById('editEmail').value = email;
            document.getElementById('editRole').value = role;
            document.getElementById('editUserForm').action = `/admin/users/update/${id}`;
        }
    </script>

</body>
</html>
