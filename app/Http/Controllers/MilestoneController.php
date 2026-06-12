<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Milestone;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MilestoneController extends Controller
{
    /**
     * Display milestones for a kegiatan
     */
    public function index(Kegiatan $kegiatan)
    {
        $milestones = $kegiatan->milestones()->get();

        return view('milestones.index', compact('kegiatan', 'milestones'));
    }

    /**
     * Store new milestone
     */
    public function store(Request $request, Kegiatan $kegiatan)
    {
        $validated = $request->validate([
            'nama_milestone' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'target_date' => 'required|date',
            'target_progress' => 'required|integer|min:0|max:100',
            'alokasi_anggaran' => 'nullable|numeric|min:0'
        ]);

        // Get next urutan
        $lastUrutan = $kegiatan->milestones()->max('urutan') ?? 0;
        $validated['urutan'] = $lastUrutan + 1;
        $validated['kegiatan_id'] = $kegiatan->id;
        $validated['status'] = 'pending';
        $validated['progress_pct'] = 0;

        $milestone = Milestone::create($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Milestone berhasil ditambahkan',
                'milestone' => $milestone
            ]);
        }

        return redirect()->back()->with('success', 'Milestone berhasil ditambahkan');
    }

    /**
     * Update milestone
     */
    public function update(Request $request, Milestone $milestone)
    {
        $validated = $request->validate([
            'nama_milestone' => 'sometimes|string|max:255',
            'deskripsi' => 'nullable|string',
            'target_date' => 'sometimes|date',
            'progress_pct' => 'sometimes|integer|min:0|max:100',
            'status' => 'sometimes|in:pending,in_progress,completed,delayed',
            'alokasi_anggaran' => 'nullable|numeric|min:0',
            'realisasi_anggaran' => 'nullable|numeric|min:0',
            'catatan' => 'nullable|string'
        ]);

        $milestone->update($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Milestone berhasil diupdate',
                'milestone' => $milestone->fresh()
            ]);
        }

        return redirect()->back()->with('success', 'Milestone berhasil diupdate');
    }

    /**
     * Mark milestone as complete
     */
    public function markComplete(Milestone $milestone)
    {
        $milestone->markAsCompleted(Auth::id());

        // Update kegiatan progress
        $this->updateKegiatanProgress($milestone->kegiatan);

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Milestone ditandai selesai',
                'milestone' => $milestone->fresh()
            ]);
        }

        return redirect()->back()->with('success', 'Milestone ditandai selesai');
    }

    /**
     * Delete milestone
     */
    public function destroy(Milestone $milestone)
    {
        $kegiatan = $milestone->kegiatan;
        $milestone->delete();

        // Reorder remaining milestones
        $kegiatan->milestones()->orderBy('urutan')->get()->each(function($m, $index) {
            $m->update(['urutan' => $index + 1]);
        });

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Milestone berhasil dihapus'
            ]);
        }

        return redirect()->back()->with('success', 'Milestone berhasil dihapus');
    }

    /**
     * Show Gantt chart view
     */
    public function ganttView(Kegiatan $kegiatan)
    {
        $milestones = $kegiatan->milestones()->get();

        // Convert milestones to Gantt data format
        $ganttData = $milestones->map(function($milestone) {
            return $milestone->toGanttData();
        });

        return view('milestones.gantt', compact('kegiatan', 'milestones', 'ganttData'));
    }

    /**
     * Get milestones for AJAX (for charts/widgets)
     */
    public function getMilestones(Kegiatan $kegiatan)
    {
        $milestones = $kegiatan->milestones()->get();

        return response()->json([
            'milestones' => $milestones,
            'overall_progress' => $kegiatan->getMilestoneProgress()
        ]);
    }

    /**
     * Bulk update milestones order
     */
    public function updateOrder(Request $request, Kegiatan $kegiatan)
    {
        $order = $request->input('order', []); // Array of milestone IDs in new order

        foreach ($order as $index => $milestoneId) {
            Milestone::where('id', $milestoneId)
                ->where('kegiatan_id', $kegiatan->id)
                ->update(['urutan' => $index + 1]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Urutan milestone berhasil diupdate'
        ]);
    }

    /**
     * Helper: Update kegiatan progress based on milestones
     */
    private function updateKegiatanProgress(Kegiatan $kegiatan)
    {
        $milestoneProgress = $kegiatan->getMilestoneProgress();
        
        // Update kegiatan progress if milestone-based
        if ($milestoneProgress > 0) {
            $kegiatan->update(['progress' => $milestoneProgress]);
        }
    }

    /**
     * Get upcoming milestones (for dashboard widget)
     */
    public function getUpcoming()
    {
        $user = Auth::user();

        $query = Milestone::with(['kegiatan', 'kegiatan.penanggungJawab'])
            ->upcoming(7);

        // Filter based on user role
        if ($user->isStaff()) {
            $query->whereHas('kegiatan', function($q) use ($user) {
                $q->where('penanggung_jawab_id', $user->id);
            });
        } elseif ($user->isKabid()) {
            $query->whereHas('kegiatan', function($q) use ($user) {
                $q->where('bidang', $user->bidang);
            });
        }

        $upcomingMilestones = $query->orderBy('target_date')->get();

        return response()->json([
            'milestones' => $upcomingMilestones
        ]);
    }

    /**
     * Get overdue milestones (for alerts)
     */
    public function getOverdue()
    {
        $user = Auth::user();

        $query = Milestone::with(['kegiatan', 'kegiatan.penanggungJawab'])
            ->overdue();

        // Filter based on user role
        if ($user->isStaff()) {
            $query->whereHas('kegiatan', function($q) use ($user) {
                $q->where('penanggung_jawab_id', $user->id);
            });
        } elseif ($user->isKabid()) {
            $query->whereHas('kegiatan', function($q) use ($user) {
                $q->where('bidang', $user->bidang);
            });
        }

        $overdueMilestones = $query->orderBy('target_date')->get();

        return response()->json([
            'milestones' => $overdueMilestones
        ]);
    }
}
