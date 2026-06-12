<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        if ($request->filled('bidang')) {
            $query->where('bidang', $request->bidang);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('jabatan', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('users.index', [
            'users'       => $users,
            'totalUsers'  => User::count(),
            'totalAdmin'  => User::where('role', 'admin')->count(),
            'totalKabid'  => User::where('role', 'kabid')->count(),
            'totalStaff'  => User::where('role', 'staff')->count(),
            'activeUsers' => User::where('status', 'aktif')->count(),
        ]);
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'     => 'required|string|max:255',
            'nip'      => 'required|string|max:255|unique:users,nip',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role'     => 'required|in:admin,kadis,kabid,staff',
            'bidang'   => 'required|in:PTR,BM,CK,SDA,UMUM',
            'jabatan'  => 'required|string|max:255',
            'foto'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status'   => 'required|in:aktif,nonaktif',
        ]);

        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            $folder = public_path('storage/foto_user');
            if (!is_dir($folder)) mkdir($folder, 0755, true);

            $foto = $request->file('foto');
            $filename = 'user_' . time() . '_' . uniqid() . '.' . $foto->getClientOriginalExtension();
            $foto->move($folder, $filename);
            $validated['foto'] = $filename;
        }

        $validated['password'] = Hash::make($validated['password']);
        User::create($validated);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan!');
    }

    public function show(User $user)
    {
        return view('users.show', [
            'user'           => $user,
            'totalKegiatan'  => $user->kegiatanDitangani()->count(),
            'kegiatanAktif'  => $user->kegiatanDitangani()->whereIn('status', ['perencanaan', 'pelaksanaan'])->count(),
            'kegiatanSelesai'=> $user->kegiatanDitangani()->where('status', 'selesai')->count(),
            'totalLaporan'   => $user->laporanProgress()->count(),
        ]);
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'nama'       => 'required|string|max:255',
            'nip'        => ['required', 'string', 'max:255', Rule::unique('users', 'nip')->ignore($user->id)],
            'email'      => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password'   => 'nullable|string|min:8|confirmed',
            'role'       => 'required|in:admin,kadis,kabid,staff',
            'bidang'     => 'required|in:PTR,BM,CK,SDA,UMUM',
            'jabatan'    => 'required|string|max:255',
            'foto'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status'     => 'required|in:aktif,nonaktif',
            'hapus_foto' => 'nullable|boolean',
        ]);

        $folder = public_path('storage/foto_user');

        // Hapus foto jika checkbox dicentang
        if ($request->has('hapus_foto') && $request->hapus_foto) {
            if (!empty($user->foto) && file_exists($folder . '/' . $user->foto)) {
                unlink($folder . '/' . $user->foto);
            }
            $validated['foto'] = null;
        }

        // Upload foto baru
        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            if (!is_dir($folder)) mkdir($folder, 0755, true);
            if (!empty($user->foto) && file_exists($folder . '/' . $user->foto)) {
                unlink($folder . '/' . $user->foto);
            }
            $foto = $request->file('foto');
            $filename = 'user_' . time() . '_' . uniqid() . '.' . $foto->getClientOriginalExtension();
            $foto->move($folder, $filename);
            $validated['foto'] = $filename;
        }

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        unset($validated['hapus_foto']);
        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'User berhasil diupdate!');
    }

    /**
     * Hapus user permanen beserta foto profil
     */
    public function destroy(User $user)
    {
        // Cegah hapus akun sendiri
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri!');
        }

        // Hapus file foto profil jika ada
        if (!empty($user->foto)) {
            $filePath = public_path('storage/foto_user/' . $user->foto);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        // Hard delete dari database
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus!');
    }

    public function restore($id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => 'aktif']);

        return redirect()->route('users.index')->with('success', 'User berhasil diaktifkan kembali!');
    }

    public function resetPassword(Request $request, User $user)
    {
        $validated = $request->validate([
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user->update(['password' => Hash::make($validated['new_password'])]);

        return back()->with('success', 'Password berhasil direset!');
    }
}