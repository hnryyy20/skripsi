<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\User;
use App\Models\LaporanProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Helpers\EvmCalculator;   // ← ADDED

class KegiatanController extends Controller
{
    /**
     * Display a listing of kegiatan dengan filter & search
     */
    public function index(Request $request)
    {
        $query = Kegiatan::with('penanggungJawab');

        // Filter by bidang
        if ($request->filled('bidang')) {
            $query->where('bidang', $request->bidang);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by tahun
        if ($request->filled('tahun')) {
            $query->whereYear('tanggal_mulai', $request->tahun);
        }

        // Search by kode atau nama kegiatan
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_kegiatan', 'like', "%{$search}%")
                  ->orWhere('nama_kegiatan', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        // Order by newest
        $kegiatan = $query->orderBy('created_at', 'desc')->paginate(10);

        // Statistics
        $totalKegiatan      = Kegiatan::count();
        $kegiatanAktif      = Kegiatan::whereIn('status', ['perencanaan', 'pelaksanaan'])->count();
        $kegiatanSelesai    = Kegiatan::where('status', 'selesai')->count();
        $kegiatanDibatalkan = Kegiatan::where('status', 'dibatalkan')->count();

        // Statistik Per Bidang
        $kegiatanPerBidang = Kegiatan::select('bidang', DB::raw('count(*) as total'))
            ->groupBy('bidang')
            ->get();

        // Total Anggaran
        $totalAnggaran = Kegiatan::sum('anggaran');

        // Get available years for filter
        $availableYears = Kegiatan::selectRaw('YEAR(tanggal_mulai) as tahun')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');

        return view('kegiatan.index', compact(
            'kegiatan',
            'totalKegiatan',
            'kegiatanAktif',
            'kegiatanSelesai',
            'kegiatanDibatalkan',
            'kegiatanPerBidang',
            'totalAnggaran',
            'availableYears'
        ));
    }

    /**
     * Show the form for creating a new kegiatan
     */
    public function create()
    {
        $users = User::whereIn('role', ['kadis', 'kabid', 'staff'])
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        return view('kegiatan.create', compact('users'));
    }

    /**
     * Store a newly created kegiatan
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kegiatan'       => 'required|string|max:255',
            'deskripsi'           => 'required|string',
            'bidang'              => 'required|in:PTR,BM,CK,SDA',
            'lokasi'              => 'required|string|max:255',
            'tanggal_mulai'       => 'required|date',
            'tanggal_selesai'     => 'required|date|after_or_equal:tanggal_mulai',
            'anggaran'            => 'required|numeric|min:0',
            'status'              => 'required|in:perencanaan,pelaksanaan,selesai,dibatalkan',
            'progress'            => 'required|integer|min:0|max:100',
            'penanggung_jawab_id' => 'required|exists:users,id'
        ]);

        $validated['kode_kegiatan'] = $this->generateKodeKegiatan($validated['bidang']);

        Kegiatan::create($validated);

        return redirect()->route('kegiatan.index')
            ->with('success', 'Kegiatan berhasil ditambahkan!');
    }

    /**
     * Display the specified kegiatan — with EVM analysis
     */
    public function show(Kegiatan $kegiatan)
    {
        // Load relationships
        $kegiatan->load(['penanggungJawab', 'laporanProgress.pelapor']);

        // Statistik kegiatan
        $totalLaporan        = $kegiatan->laporanProgress()->count();
        $totalRealisasi      = $kegiatan->laporanProgress()->sum('realisasi_anggaran');
        $persentaseRealisasi = $kegiatan->anggaran > 0
            ? ($totalRealisasi / $kegiatan->anggaran) * 100
            : 0;

        // Sisa hari
        $sisaHari = now()->diffInDays($kegiatan->tanggal_selesai, false);

        // ── EVM CALCULATION ─────────────────────────────────────────────
       $evm = EvmCalculator::calculate(
    (float) $kegiatan->anggaran,
    $kegiatan->tanggal_mulai,
    $kegiatan->tanggal_selesai,
    (float) $kegiatan->progress,
    (float) $totalRealisasi
);
        // ────────────────────────────────────────────────────────────────

        return view('kegiatan.show', compact(
            'kegiatan',
            'totalLaporan',
            'totalRealisasi',
            'persentaseRealisasi',
            'sisaHari',
            'evm'           // ← ADDED
        ));
    }

    /**
     * Show the form for editing kegiatan
     */
    public function edit(Kegiatan $kegiatan)
    {
        $users = User::whereIn('role', ['kadis', 'kabid', 'staff'])
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        return view('kegiatan.edit', compact('kegiatan', 'users'));
    }

    /**
     * Update the specified kegiatan
     */
    public function update(Request $request, Kegiatan $kegiatan)
    {
        $validated = $request->validate([
            'nama_kegiatan'       => 'required|string|max:255',
            'deskripsi'           => 'required|string',
            'bidang'              => 'required|in:PTR,BM,CK,SDA',
            'lokasi'              => 'required|string|max:255',
            'tanggal_mulai'       => 'required|date',
            'tanggal_selesai'     => 'required|date|after_or_equal:tanggal_mulai',
            'anggaran'            => 'required|numeric|min:0',
            'status'              => 'required|in:perencanaan,pelaksanaan,selesai,dibatalkan',
            'progress'            => 'required|integer|min:0|max:100',
            'penanggung_jawab_id' => 'required|exists:users,id'
        ]);

        $kegiatan->update($validated);

        return redirect()->route('kegiatan.index')
            ->with('success', 'Kegiatan berhasil diupdate!');
    }

    /**
     * Soft delete kegiatan (ubah status jadi dibatalkan)
     */
    public function destroy(Kegiatan $kegiatan)
    {
        $kegiatan->update(['status' => 'dibatalkan']);

        return redirect()->route('kegiatan.index')
            ->with('success', 'Kegiatan berhasil dibatalkan!');
    }

    /**
     * Generate kode kegiatan otomatis
     * Format: BIDANG-TAHUN-NOMOR (contoh: PTR-2026-001)
     */
    private function generateKodeKegiatan($bidang)
    {
        $tahun  = now()->year;
        $prefix = "{$bidang}-{$tahun}-";

        $lastKegiatan = Kegiatan::where('kode_kegiatan', 'like', "{$prefix}%")
            ->orderBy('kode_kegiatan', 'desc')
            ->first();

        $newNumber = $lastKegiatan
            ? ((int) substr($lastKegiatan->kode_kegiatan, -3)) + 1
            : 1;

        return $prefix . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Restore deleted kegiatan
     */
    public function restore($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);
        $kegiatan->update(['status' => 'perencanaan']);

        return redirect()->route('kegiatan.index')
            ->with('success', 'Kegiatan berhasil direstore!');
    }

    /**
     * Export kegiatan detail to PDF
     */
    public function exportPdf($id)
    {
        $kegiatan = Kegiatan::with([
            'penanggungJawab',
            'laporanProgress' => function($q) { $q->orderBy('tanggal_laporan', 'desc'); },
'milestones'      => function($q) { $q->orderBy('urutan'); },
        ])->findOrFail($id);

        $totalRealisasi  = $kegiatan->laporanProgress->sum('realisasi_anggaran');
        $budgetEfficiency = $kegiatan->anggaran > 0
            ? ($totalRealisasi / $kegiatan->anggaran) * 100
            : 0;

        $daysRemaining = now()->diffInDays($kegiatan->tanggal_selesai, false);
        $totalDays     = $kegiatan->tanggal_mulai->diffInDays($kegiatan->tanggal_selesai);
        $daysElapsed   = $kegiatan->tanggal_mulai->diffInDays(now());

        // Hitung EVM untuk PDF juga
       $evm = EvmCalculator::calculate(
    (float) $kegiatan->anggaran,
    $kegiatan->tanggal_mulai,
    $kegiatan->tanggal_selesai,
    (float) $kegiatan->progress,
    (float) $totalRealisasi
);
        $data = [
            'kegiatan'        => $kegiatan,
            'totalRealisasi'  => $totalRealisasi,
            'budgetEfficiency'=> $budgetEfficiency,
            'daysRemaining'   => $daysRemaining,
            'totalDays'       => $totalDays,
            'daysElapsed'     => $daysElapsed,
            'evm'             => $evm,   // ← ADDED
            'generatedAt'     => now()->format('d F Y H:i'),
            'generatedBy'     => auth()->user()->nama,
        ];

        $pdf = Pdf::loadView('kegiatan.pdf', $data);
        $pdf->setPaper('A4', 'portrait');
        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled'      => true,
            'defaultFont'          => 'sans-serif',
        ]);

        $filename = 'Kegiatan_' . $kegiatan->kode_kegiatan . '_' . date('Ymd') . '.pdf';

        return $pdf->download($filename);
    }
}