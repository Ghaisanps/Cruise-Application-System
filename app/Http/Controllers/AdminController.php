<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;

use App\Models\Menu;
use App\Models\User;
use Hash;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AdminController extends Controller
{
    //
    public function dashboard()
    {
        $totalKasir = User::where('role', 'kasir')->count();
        $activeKasir = session('active_kasir'); // dari login kasir

        return view('admin.dashboard', compact('totalKasir', 'activeKasir'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:5',
            'role' => 'required',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return back()->with('success', 'User berhasil dibuat!');
    }

    public function deleteUser($id)
    {
        User::find($id)->delete();

        return back()->with('success', 'User berhasil dihapus!');
    }

    // Halaman Manajemen User
    public function users()
    {
        $users = User::all(); // semua admin & kasir

        return view('admin.users', compact('users'));
    }

    // Store user
    public function userstore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:admin,kasir',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->back()->with('success', 'User berhasil ditambahkan!');
    }

    // Update user
    public function userupdate(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$id,
            'role' => 'required|in:admin,kasir',
            'password' => 'nullable|min:6',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->back()->with('success', 'User berhasil diupdate!');
    }

    // Delete user
    public function userdestroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->back()->with('success', 'User berhasil dihapus!');
    }

    public function menuindex()
    {
        $menus = Menu::all();

        return view('admin.menu', compact('menus'));
    }

    // Tambah menu baru
    public function menustore(Request $request)
    {
        // Validasi data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string|max:100',
            'price' => 'required|numeric',
            'status' => 'required|in:tersedia,habis',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
        ]);

        // Ambil data yang valid
        $data = $request->only(['name', 'description', 'category', 'price', 'status']);

        // Upload gambar jika ada
        if ($request->hasFile('image')) {
            // Simpan di storage/app/public/menus
            $data['image'] = $request->file('image')->store('menus', 'public');
        }

        // Buat menu baru
        Menu::create($data);

        // Redirect dengan pesan sukses
        return redirect()->back()->with('success', 'Menu berhasil ditambahkan!');
    }

    // Update menu
    public function menuupdate(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        // Validasi
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string|max:100',
            'price' => 'required|numeric',
            'status' => 'required|in:tersedia,habis',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240', // 10 MB
        ]);

        // Ambil data valid
        $data = $request->only(['name', 'description', 'category', 'price', 'status']);

        // Upload gambar jika ada
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($menu->image && \Storage::disk('public')->exists($menu->image)) {
                \Storage::disk('public')->delete($menu->image);
            }

            // Simpan gambar baru
            $data['image'] = $request->file('image')->store('menus', 'public');
        }

        // Update menu
        $menu->update($data);

        return redirect()->back()->with('success', 'Menu berhasil diupdate!');
    }

    // Hapus menu
    public function menudestroy($id)
    {
        $menu = Menu::findOrFail($id);

        if ($menu->image && file_exists(public_path('images/menus/'.$menu->image))) {
            unlink(public_path('images/menus/'.$menu->image));
        }

        $menu->delete();

        return redirect()->back()->with('success', 'Menu berhasil dihapus!');
    }

    public function menuByTable($table)
    {
        $menus = Menu::all(); // semua menu café

        return view('admin.table', compact('menus', 'table'));
    }

    public function generateTableQRCodes()
    {
        $totalMeja = 10; // jumlah meja
        $qrCodes = [];

        for ($i = 1; $i <= $totalMeja; $i++) {
            $qrData = QrCode::size(200)->generate(route('menu.table', $i));
            $fileName = "qr_meja_$i.svg";
            Storage::disk('public')->put("qrcodes/$fileName", $qrData);
            $qrCodes[$i] = asset("storage/qrcodes/$fileName");
        }

        return view('admin.qr_list', compact('qrCodes'));
    }
}
