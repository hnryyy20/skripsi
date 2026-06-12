<?php

namespace App\Http\Controllers;

use App\Models\LaporanProgress;
use App\Models\Kegiatan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RekapKegiatanExport;
use App\Exports\RekapAnggaranExport;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    /**
     * Display a listing of laporan dengan filter
     */
    public function index(Request $request)
    {
        $query = LaporanProgress::with(['kegiatan', 'pelapor']);

        if ($request->filled('kegiatan_id')) {
            $query->where('kegiatan_id', $request->kegiatan_id);
        }

        if ($request->filled('bidang')) {
            $query->whereHas('kegiatan', fn($q) => $q->where('bidang', $request->bidang));
        }

        if ($request->filled('tanggal_dari')) {
            $query->where('tanggal_laporan', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->where('tanggal_laporan', '<=', $request->tanggal_sampai);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(fn($q) => $q
                ->whereHas('kegiatan', fn($subQ) => $subQ
                    ->where('nama_kegiatan', 'like', "%{$search}%")
                    ->orWhere('kode_kegiatan', 'like', "%{$search}%"))
                ->orWhereHas('pelapor', fn($subQ) => $subQ
                    ->where('nama', 'like', "%{$search}%"))
            );
        }

        $laporan = $query->orderBy('tanggal_laporan', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $totalLaporan = LaporanProgress::count();
        $laporanBulanIni = LaporanProgress::whereMonth('tanggal_laporan', now()->month)
            ->whereYear('tanggal_laporan', now()->year)
            ->count();
        $totalRealisasi = LaporanProgress::sum('realisasi_anggaran');
        $avgProgress = LaporanProgress::avg('progress_fisik');

        $kegiatanList = Kegiatan::select('id', 'kode_kegiatan', 'nama_kegiatan', 'bidang')
            ->orderBy('kode_kegiatan')
            ->get();

        return view('laporan.index', compact(
            'laporan', 'totalLaporan', 'laporanBulanIni', 'totalRealisasi', 'avgProgress', 'kegiatanList'
        ));
    }

    /**
     * Show form for creating laporan
     */
    public function create(Request $request)
    {
        $kegiatanId = $request->query('kegiatan_id');

        $kegiatanList = Kegiatan::whereIn('status', ['perencanaan', 'pelaksanaan'])
            ->with('penanggungJawab')
            ->orderBy('kode_kegiatan')
            ->get();

        $selectedKegiatan = $kegiatanId ? Kegiatan::find($kegiatanId) : null;

        return view('laporan.create', compact('kegiatanList', 'selectedKegiatan'));
    }

    /**
     * Store new laporan
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kegiatan_id' => 'required|exists:kegiatan,id',
            'tanggal_laporan' => 'required|date',
            'progress_fisik' => 'required|integer|min:0|max:100',
            'realisasi_anggaran' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
            'kendala' => 'nullable|string',
            'solusi' => 'nullable|string',
            'dokumentasi_foto' => 'nullable|image|mimes:jpeg,png,jpg|max:5120', // 5MB
        ]);

        if ($request->hasFile('dokumentasi_foto')) {
            $foto = $request->file('dokumentasi_foto');
            $filename = 'laporan_' . time() . '_' . uniqid() . '.' . $foto->getClientOriginalExtension();

            $destinationPath = public_path('storage/dokumentasi');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $foto->move($destinationPath, $filename);

            $validated['dokumentasi_foto'] = $filename;
        }

        $validated['dilaporkan_oleh'] = Auth::id();

        $laporan = LaporanProgress::create($validated);

        $this->updateKegiatanProgress($validated['kegiatan_id']);

        return redirect()->route('laporan.show', $laporan->id)
            ->with('success', 'Laporan progress berhasil ditambahkan!');
    }

    /**
     * Show laporan detail
     */
    public function show(LaporanProgress $laporan)
    {
        $laporan->load(['kegiatan.penanggungJawab', 'pelapor']);

        $timelineLaporan = LaporanProgress::where('kegiatan_id', $laporan->kegiatan_id)
            ->with('pelapor')
            ->orderBy('tanggal_laporan', 'desc')
            ->get();

        $fotoDokumentasi = [];
        if ($laporan->dokumentasi_foto) {
            $fotoDokumentasi[] = $laporan->dokumentasi_foto;
        }

        return view('laporan.show', compact('laporan', 'timelineLaporan', 'fotoDokumentasi'));
    }

    /**
     * Show form edit laporan
     */
    public function edit(LaporanProgress $laporan)
    {
        $laporan->load('kegiatan');

        $kegiatanList = Kegiatan::whereIn('status', ['perencanaan', 'pelaksanaan'])
            ->orderBy('kode_kegiatan')
            ->get();

        $fotoDokumentasi = [];
        if ($laporan->dokumentasi_foto) {
            $fotoDokumentasi[] = $laporan->dokumentasi_foto;
        }

        return view('laporan.edit', compact('laporan', 'kegiatanList', 'fotoDokumentasi'));
    }

    /**
     * Update laporan
     */
    public function update(Request $request, LaporanProgress $laporan)
    {
        $validated = $request->validate([
            'kegiatan_id' => 'required|exists:kegiatan,id',
            'tanggal_laporan' => 'required|date',
            'progress_fisik' => 'required|integer|min:0|max:100',
            'realisasi_anggaran' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
            'kendala' => 'nullable|string',
            'solusi' => 'nullable|string',
            'dokumentasi_foto' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'hapus_foto' => 'nullable|boolean',
        ]);

        $destinationPath = public_path('storage/dokumentasi');

        // Hapus foto lama jika diminta
        if ($request->has('hapus_foto') && $request->hapus_foto) {
            if ($laporan->dokumentasi_foto) {
                $filePath = $destinationPath . '/' . $laporan->dokumentasi_foto;
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
                $validated['dokumentasi_foto'] = null;
            }
        }

        // Upload foto baru
        if ($request->hasFile('dokumentasi_foto')) {
            // Hapus foto lama jika ada
            if ($laporan->dokumentasi_foto) {
                $filePath = $destinationPath . '/' . $laporan->dokumentasi_foto;
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }

            $foto = $request->file('dokumentasi_foto');
            $filename = 'laporan_' . time() . '_' . uniqid() . '.' . $foto->getClientOriginalExtension();

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $foto->move($destinationPath, $filename);
            $validated['dokumentasi_foto'] = $filename;
        }

        $laporan->update($validated);

        $this->updateKegiatanProgress($validated['kegiatan_id']);

        return redirect()->route('laporan.show', $laporan->id)
            ->with('success', 'Laporan progress berhasil diupdate!');
    }

    /**
     * Delete laporan
     */
    public function destroy(LaporanProgress $laporan)
    {
        $kegiatanId = $laporan->kegiatan_id;

        if ($laporan->dokumentasi_foto) {
            $filePath = public_path('storage/dokumentasi/' . $laporan->dokumentasi_foto);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $laporan->delete();
        $this->updateKegiatanProgress($kegiatanId);

        return redirect()->route('laporan.index')
            ->with('success', 'Laporan berhasil dihapus!');
    }

    /**
     * Update progress kegiatan otomatis
     */
    private function updateKegiatanProgress($kegiatanId)
    {
        $laporanTerakhir = LaporanProgress::where('kegiatan_id', $kegiatanId)
            ->orderBy('tanggal_laporan', 'desc')
            ->first();

        if ($laporanTerakhir) {
            Kegiatan::where('id', $kegiatanId)->update(['progress' => $laporanTerakhir->progress_fisik]);
        } else {
            Kegiatan::where('id', $kegiatanId)->update(['progress' => 0]);
        }
    }

    /**
     * Get laporan by kegiatan
     */
    public function byKegiatan($kegiatanId)
    {
        return redirect()->route('laporan.index', ['kegiatan_id' => $kegiatanId]);
    }

    /**
     * Rekap Kegiatan
     */
    public function rekapKegiatan(Request $request)
    {
        $query = Kegiatan::with(['penanggungJawab', 'laporanProgress']);

        if ($request->filled('bidang')) {
            $query->where('bidang', $request->bidang);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('tahun')) {
            $query->whereYear('tanggal_mulai', $request->tahun);
        }
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal_mulai', $request->bulan);
        }

        $kegiatan = $query->orderBy('tanggal_mulai', 'desc')->get();

        $totalKegiatan = Kegiatan::count();
        $totalAnggaran = Kegiatan::sum('anggaran');
        $totalRealisasi = LaporanProgress::sum('realisasi_anggaran');
        $avgProgress = Kegiatan::avg('progress');

        $statusBreakdown = Kegiatan::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        $statusPerencanaan = $statusBreakdown->get('perencanaan')->total ?? 0;
        $statusPelaksanaan = $statusBreakdown->get('pelaksanaan')->total ?? 0;
        $statusSelesai = $statusBreakdown->get('selesai')->total ?? 0;
        $statusDibatalkan = $statusBreakdown->get('dibatalkan')->total ?? 0;

        $bidangBreakdown = Kegiatan::select(
            'bidang',
            DB::raw('count(*) as total'),
            DB::raw('sum(anggaran) as total_anggaran'),
            DB::raw('avg(progress) as avg_progress')
        )
            ->groupBy('bidang')
            ->get();

        $monthlyProgress = Kegiatan::select(
            DB::raw('MONTH(tanggal_mulai) as bulan'),
            DB::raw('count(*) as total'),
            DB::raw('avg(progress) as avg_progress')
        )
            ->whereYear('tanggal_mulai', $request->filled('tahun') ? $request->tahun : now()->year)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $topKegiatan = Kegiatan::with('penanggungJawab')
            ->where('progress', '>', 0)
            ->orderBy('progress', 'desc')
            ->limit(10)
            ->get();

        $availableYears = Kegiatan::selectRaw('YEAR(tanggal_mulai) as tahun')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');

        return view('laporan.rekap-kegiatan', compact(
            'kegiatan',
            'totalKegiatan',
            'totalAnggaran',
            'totalRealisasi',
            'avgProgress',
            'statusPerencanaan',
            'statusPelaksanaan',
            'statusSelesai',
            'statusDibatalkan',
            'bidangBreakdown',
            'monthlyProgress',
            'topKegiatan',
            'availableYears'
        ));
    }

    /**
     * Export Rekap Kegiatan to Excel
     */
    public function exportKegiatanExcel(Request $request)
    {
        $filters = $request->only(['bidang', 'status', 'tahun']);
        $filename = 'rekap-kegiatan-' . date('Y-m-d-His') . '.xlsx';
        return Excel::download(new RekapKegiatanExport($filters), $filename);
    }

    /**
     * Export Rekap Kegiatan to PDF
     */
    public function exportPdf(Request $request)
    {
        $query = Kegiatan::with(['penanggungJawab']);

        if ($request->filled('bidang')) {
            $query->where('bidang', $request->bidang);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('tahun')) {
            $query->whereYear('tanggal_mulai', $request->tahun);
        }

        $kegiatan = $query->orderBy('tanggal_mulai', 'desc')->get();

        $totalKegiatan = $kegiatan->count();
        $totalAnggaran = $kegiatan->sum('anggaran');
        $avgProgress = $kegiatan->avg('progress');

        $pdf = Pdf::loadView('laporan.rekap-kegiatan-pdf', compact(
            'kegiatan',
            'totalKegiatan',
            'totalAnggaran',
            'avgProgress'
        ));

        $filename = 'Rekap_Kegiatan_' . date('YmdHis') . '.pdf';
        return $pdf->download($filename);
    }

    /**
     * Rekap Anggaran
     */
    public function rekapAnggaran(Request $request)
    {
        $query = Kegiatan::with(['penanggungJawab', 'laporanProgress']);

        if ($request->filled('bidang')) {
            $query->where('bidang', $request->bidang);
        }
        if ($request->filled('tahun')) {
            $query->whereYear('tanggal_mulai', $request->tahun);
        }

        $kegiatan = $query->get();

        $totalAnggaran = Kegiatan::sum('anggaran');
        $totalRealisasi = LaporanProgress::sum('realisasi_anggaran');
        $sisaAnggaran = $totalAnggaran - $totalRealisasi;
        $persenPenyerapan = $totalAnggaran > 0 ? ($totalRealisasi / $totalAnggaran) * 100 : 0;

        $bidangBreakdown = Kegiatan::select('bidang')
            ->selectRaw('SUM(anggaran) as total_anggaran')
            ->selectRaw('COUNT(*) as total_kegiatan')
            ->with(['laporanProgress' => function ($query) {
                $query->select('kegiatan_id')
                    ->selectRaw('SUM(realisasi_anggaran) as total_realisasi')
                    ->groupBy('kegiatan_id');
            }])
            ->groupBy('bidang')
            ->get()
            ->map(function ($item) {
                $totalRealisasi = LaporanProgress::whereHas('kegiatan', function ($q) use ($item) {
                    $q->where('bidang', $item->bidang);
                })->sum('realisasi_anggaran');

                $item->total_realisasi = $totalRealisasi;
                $item->sisa_anggaran = $item->total_anggaran - $totalRealisasi;
                $item->persen_penyerapan = $item->total_anggaran > 0
                    ? ($totalRealisasi / $item->total_anggaran) * 100
                    : 0;

                return $item;
            });

        $monthlyData = Kegiatan::select(DB::raw('MONTH(tanggal_mulai) as bulan'))
            ->selectRaw('SUM(anggaran) as total_anggaran')
            ->whereYear('tanggal_mulai', $request->filled('tahun') ? $request->tahun : now()->year)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get()
            ->map(function ($item) use ($request) {
                $realisasi = LaporanProgress::whereHas('kegiatan', function ($q) use ($item, $request) {
                    $q->whereMonth('tanggal_mulai', $item->bulan);
                    if ($request->filled('tahun')) {
                        $q->whereYear('tanggal_mulai', $request->tahun);
                    }
                })->sum('realisasi_anggaran');

                $item->total_realisasi = $realisasi;
                return $item;
            });

        $topRealisasi = Kegiatan::with(['penanggungJawab', 'laporanProgress'])
            ->get()
            ->map(function ($item) {
                $item->total_realisasi = $item->laporanProgress->sum('realisasi_anggaran');
                return $item;
            })
            ->sortByDesc('total_realisasi')
            ->take(10);

        $statusFinancial = Kegiatan::select('status')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(anggaran) as total_anggaran')
            ->groupBy('status')
            ->get()
            ->map(function ($item) {
                $realisasi = LaporanProgress::whereHas('kegiatan', function ($q) use ($item) {
                    $q->where('status', $item->status);
                })->sum('realisasi_anggaran');

                $item->total_realisasi = $realisasi;
                return $item;
            });

        $availableYears = Kegiatan::selectRaw('YEAR(tanggal_mulai) as tahun')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');

        return view('laporan.rekap-anggaran', compact(
            'kegiatan',
            'totalAnggaran',
            'totalRealisasi',
            'sisaAnggaran',
            'persenPenyerapan',
            'bidangBreakdown',
            'monthlyData',
            'topRealisasi',
            'statusFinancial',
            'availableYears'
        ));
    }

    /**
     * Export Rekap Anggaran to Excel
     */
    public function exportAnggaranExcel(Request $request)
    {
        $filters = $request->only(['bidang', 'tahun']);
        $filename = 'rekap-anggaran-' . date('Y-m-d-His') . '.xlsx';
        return Excel::download(new RekapAnggaranExport($filters), $filename);
    }

    /**
     * Export Rekap Anggaran to PDF
     */
    public function exportAnggaranPdf(Request $request)
    {
        $query = Kegiatan::with(['penanggungJawab', 'laporanProgress']);

        if ($request->filled('bidang')) {
            $query->where('bidang', $request->bidang);
        }
        if ($request->filled('tahun')) {
            $query->whereYear('tanggal_mulai', $request->tahun);
        }

        $kegiatan = $query->get()->map(function ($item) {
            $item->total_realisasi = $item->laporanProgress->sum('realisasi_anggaran');
            $item->sisa_anggaran = $item->anggaran - $item->total_realisasi;
            $item->persen_realisasi = $item->anggaran > 0 ? ($item->total_realisasi / $item->anggaran) * 100 : 0;
            return $item;
        });

        $totalAnggaran = $kegiatan->sum('anggaran');
        $totalRealisasi = $kegiatan->sum('total_realisasi');
        $sisaAnggaran = $totalAnggaran - $totalRealisasi;
        $persenPenyerapan = $totalAnggaran > 0 ? ($totalRealisasi / $totalAnggaran) * 100 : 0;

        $pdf = Pdf::loadView('laporan.rekap-anggaran-pdf', compact(
            'kegiatan',
            'totalAnggaran',
            'totalRealisasi',
            'sisaAnggaran',
            'persenPenyerapan'
        ));

        $filename = 'Rekap_Anggaran_' . date('YmdHis') . '.pdf';
        return $pdf->download($filename);
    }
}