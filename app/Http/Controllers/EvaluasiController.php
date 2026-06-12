<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\EvaluasiKegiatan;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EvaluasiController extends Controller
{
    /**
     * Show evaluation form for kegiatan
     */
    public function create(Kegiatan $kegiatan)
    {
        // Check authorization
        if (!Auth::user()->isKadis() && !Auth::user()->isKabid() && !Auth::user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki akses untuk mengevaluasi kegiatan');
        }

        // Check if kegiatan is completed
        if ($kegiatan->status !== 'selesai') {
            return redirect()->back()->with('error', 'Hanya kegiatan yang sudah selesai yang dapat dievaluasi');
        }

        // Check if already evaluated
        if ($kegiatan->hasEvaluasi()) {
            return redirect()->route('evaluasi.show', $kegiatan->evaluasi->id)
                ->with('info', 'Kegiatan ini sudah dievaluasi. Anda dapat mengedit evaluasi.');
        }

        return view('evaluasi.create', compact('kegiatan'));
    }

    /**
     * Store evaluation
     */
    public function store(Request $request, Kegiatan $kegiatan)
    {
        $validated = $request->validate([
            'rating_waktu' => 'required|integer|min:1|max:5',
            'rating_kualitas' => 'required|integer|min:1|max:5',
            'rating_anggaran' => 'required|integer|min:1|max:5',
            'rating_target' => 'required|integer|min:1|max:5',
            'catatan' => 'nullable|string',
            'rekomendasi' => 'nullable|string'
        ]);

        $validated['kegiatan_id'] = $kegiatan->id;
        $validated['evaluated_by'] = Auth::id();

        $evaluasi = EvaluasiKegiatan::create($validated);

        // Create notification for penanggung jawab
        if ($kegiatan->penanggungJawab) {
            Notification::create([
                'user_id' => $kegiatan->penanggung_jawab_id,
                'kegiatan_id' => $kegiatan->id,
                'type' => 'evaluation_needed',
                'title' => 'Evaluasi Kegiatan Selesai',
                'message' => "Kegiatan '{$kegiatan->nama_kegiatan}' telah dievaluasi dengan score {$evaluasi->score_total}/5.0",
                'priority' => 'medium'
            ]);
        }

        return redirect()->route('evaluasi.show', $evaluasi->id)
            ->with('success', 'Evaluasi berhasil disimpan');
    }

    /**
     * Show evaluation detail
     */
    public function show(EvaluasiKegiatan $evaluasi)
    {
        $evaluasi->load(['kegiatan', 'evaluator']);

        return view('evaluasi.show', compact('evaluasi'));
    }

    /**
     * Show edit evaluation form
     */
    public function edit(EvaluasiKegiatan $evaluasi)
    {
        // Check authorization
        if (!Auth::user()->isKadis() && !Auth::user()->isKabid() && !Auth::user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit evaluasi');
        }

        // Only evaluator can edit (or admin/kadis)
        if ($evaluasi->evaluated_by !== Auth::id() && !Auth::user()->isKadis() && !Auth::user()->isAdmin()) {
            abort(403, 'Anda tidak dapat mengedit evaluasi orang lain');
        }

        $kegiatan = $evaluasi->kegiatan;

        return view('evaluasi.edit', compact('evaluasi', 'kegiatan'));
    }

    /**
     * Update evaluation
     */
    public function update(Request $request, EvaluasiKegiatan $evaluasi)
    {
        $validated = $request->validate([
            'rating_waktu' => 'required|integer|min:1|max:5',
            'rating_kualitas' => 'required|integer|min:1|max:5',
            'rating_anggaran' => 'required|integer|min:1|max:5',
            'rating_target' => 'required|integer|min:1|max:5',
            'catatan' => 'nullable|string',
            'rekomendasi' => 'nullable|string'
        ]);

        $evaluasi->update($validated);

        return redirect()->route('evaluasi.show', $evaluasi->id)
            ->with('success', 'Evaluasi berhasil diupdate');
    }

    /**
     * Performance dashboard - show all evaluations with rankings
     */
    public function performanceDashboard(Request $request)
    {
        // Get filter params
        $bidang = $request->get('bidang');
        $periode = $request->get('periode', 30); // default 30 days
        $status = $request->get('status');

        // Base query
        $query = EvaluasiKegiatan::with(['kegiatan', 'evaluator']);

        // Apply filters
        if ($bidang) {
            $query->whereHas('kegiatan', function($q) use ($bidang) {
                $q->where('bidang', $bidang);
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($periode !== 'all') {
            $query->recentEvaluations($periode);
        }

        // Get evaluations sorted by score
        $evaluations = $query->orderBy('score_total', 'desc')->get();

        // Calculate statistics
        $stats = [
            'total_evaluations' => $evaluations->count(),
            'avg_score' => $evaluations->avg('score_total'),
            'memuaskan' => $evaluations->where('status', 'memuaskan')->count(),
            'cukup' => $evaluations->where('status', 'cukup')->count(),
            'kurang' => $evaluations->where('status', 'kurang')->count(),
            'tepat_waktu' => $evaluations->where('tepat_waktu', true)->count(),
            'sesuai_anggaran' => $evaluations->where('sesuai_anggaran', true)->count(),
        ];

        // Top performers
        $topPerformers = $evaluations->take(10);

        // Low performers (need improvement)
        $lowPerformers = $evaluations->sortBy('score_total')->take(10);

        // Performance by bidang
        $performanceByBidang = Kegiatan::select('bidang')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('AVG(evaluasi_kegiatan.score_total) as avg_score')
            ->join('evaluasi_kegiatan', 'kegiatan.id', '=', 'evaluasi_kegiatan.kegiatan_id')
            ->groupBy('bidang')
            ->get();

        return view('evaluasi.performance', compact(
            'evaluations',
            'stats',
            'topPerformers',
            'lowPerformers',
            'performanceByBidang',
            'bidang',
            'periode',
            'status'
        ));
    }

    /**
     * Export evaluation report (PDF/Excel)
     */
    public function exportEvaluation(Request $request, $format = 'pdf')
    {
        // Implementation for export
        // Similar to existing export functions
    }
}
