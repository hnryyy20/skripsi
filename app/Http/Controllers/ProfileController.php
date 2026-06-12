<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kegiatan;
use App\Models\LaporanProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class ProfileController extends Controller
{
    /**
     * Display the user's profile with statistics
     */
    public function edit()
    {
        $user = Auth::user();
        $stats = [];

        if ($user->isAdmin()) {
            $stats['total_users']    = User::count();
            $stats['total_kegiatan'] = Kegiatan::count();
            $stats['total_laporan']  = LaporanProgress::count();
            $stats['kegiatan_aktif'] = Kegiatan::where('status', 'pelaksanaan')->count();
        } elseif ($user->isKadis()) {
            $stats['total_kegiatan']  = Kegiatan::count();
            $stats['total_laporan']   = LaporanProgress::count();
            $stats['kegiatan_selesai'] = Kegiatan::where('status', 'selesai')->count();
            $stats['avg_progress']    = Kegiatan::avg('progress');
        } elseif ($user->isKabid()) {
            $stats['total_kegiatan']  = Kegiatan::where('bidang', $user->bidang)->count();
            $stats['kegiatan_selesai'] = Kegiatan::where('bidang', $user->bidang)->where('status', 'selesai')->count();
            $stats['kegiatan_aktif']  = Kegiatan::where('bidang', $user->bidang)->where('status', 'pelaksanaan')->count();
            $stats['avg_progress']    = Kegiatan::where('bidang', $user->bidang)->avg('progress');
        } else {
            $stats['kegiatan_ditangani'] = Kegiatan::where('penanggung_jawab_id', $user->id)->count();
            $stats['laporan_dibuat']     = LaporanProgress::where('dilaporkan_oleh', $user->id)->count();
            $stats['kegiatan_selesai']   = Kegiatan::where('penanggung_jawab_id', $user->id)->where('status', 'selesai')->count();
            $stats['kegiatan_aktif']     = Kegiatan::where('penanggung_jawab_id', $user->id)->where('status', 'pelaksanaan')->count();
        }

        if ($user->isAdmin() || $user->isKadis()) {
            $recentKegiatan = Kegiatan::with('penanggungJawab')->orderBy('updated_at', 'desc')->limit(5)->get();
        } elseif ($user->isKabid()) {
            $recentKegiatan = Kegiatan::with('penanggungJawab')->where('bidang', $user->bidang)->orderBy('updated_at', 'desc')->limit(5)->get();
        } else {
            $recentKegiatan = Kegiatan::with('penanggungJawab')->where('penanggung_jawab_id', $user->id)->orderBy('updated_at', 'desc')->limit(5)->get();
        }

        $recentLaporan = LaporanProgress::with(['kegiatan', 'pelapor'])
            ->where('dilaporkan_oleh', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('profile.edit', compact('user', 'stats', 'recentKegiatan', 'recentLaporan'));
    }

    /**
     * Update profile information
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'nama'    => ['required', 'string', 'max:255'],
            'email'   => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'nip'     => ['nullable', 'string', 'max:50'],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'no_hp'   => ['nullable', 'string', 'max:20'],
        ]);

        $user->update($validated);

        return redirect()->route('profile.edit')->with('success', 'Profil berhasil diupdate!');
    }

    /**
     * Update foto profil (LOCALHOST)
     */
    public function updateFoto(Request $request)
    {
        $request->validate([
            'foto' => ['required', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ]);

        $user   = Auth::user();
        $folder = public_path('storage/foto_user');

        if (!is_dir($folder)) mkdir($folder, 0755, true);

        // Hapus foto lama jika ada
        if (!empty($user->foto) && file_exists($folder . '/' . $user->foto)) {
            unlink($folder . '/' . $user->foto);
        }

        $foto     = $request->file('foto');
        $filename = 'user_' . time() . '_' . uniqid() . '.' . $foto->getClientOriginalExtension();
        $foto->move($folder, $filename);

        $user->update(['foto' => $filename]);

        return redirect()->route('profile.edit')->with('success', 'Foto profil berhasil diupdate!');
    }

    /**
     * Hapus foto profil (LOCALHOST)
     */
    public function hapusFoto()
    {
        $user = Auth::user();

        if (!empty($user->foto)) {
            $filePath = public_path('storage/foto_user/' . $user->foto);
            if (file_exists($filePath)) unlink($filePath);
        }

        $user->update(['foto' => null]);

        return redirect()->route('profile.edit')->with('success', 'Foto profil berhasil dihapus!');
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = Auth::user();
        $user->update(['password' => Hash::make($validated['password'])]);

        return redirect()->route('profile.edit')->with('success', 'Password berhasil diubah!');
    }

    /**
     * Delete account
     */
    public function destroy(Request $request)
    {
        $request->validate(['password' => ['required', 'current_password']]);

        $user = Auth::user();
        Auth::logout();
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}