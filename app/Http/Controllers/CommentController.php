<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CommentController extends Controller
{
    /**
     * Store new comment
     */
    public function store(Request $request, Kegiatan $kegiatan)
    {
        $validated = $request->validate([
            'comment_text' => 'required|string',
            'type' => 'required|in:comment,feedback,question,update',
            'attachments.*' => 'nullable|file|max:5120' // Max 5MB per file
        ]);

        $validated['kegiatan_id'] = $kegiatan->id;
        $validated['user_id'] = Auth::id();

        // Extract mentions from comment text
        $mentions = Comment::extractMentions($validated['comment_text']);
        if (!empty($mentions)) {
            $validated['mentions'] = $mentions;
        }

        // Handle file attachments
        if ($request->hasFile('attachments')) {
            $attachmentNames = [];
            foreach ($request->file('attachments') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('comment_attachments', $filename, 'public');
                $attachmentNames[] = $filename;
            }
            $validated['attachments'] = implode(',', $attachmentNames);
        }

        // Set status for feedback/question types
        if (in_array($validated['type'], ['feedback', 'question'])) {
            $validated['status'] = 'open';
        }

        $comment = Comment::create($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Komentar berhasil ditambahkan',
                'comment' => $comment->load('user')
            ]);
        }

        return redirect()->back()->with('success', 'Komentar berhasil ditambahkan');
    }

    /**
     * Update comment
     */
    public function update(Request $request, Comment $comment)
    {
        // Check authorization
        if (!$comment->canEdit()) {
            abort(403, 'Anda tidak dapat mengedit komentar ini');
        }

        $validated = $request->validate([
            'comment_text' => 'required|string',
            'type' => 'sometimes|in:comment,feedback,question,update'
        ]);

        // Re-extract mentions if text changed
        if (isset($validated['comment_text'])) {
            $mentions = Comment::extractMentions($validated['comment_text']);
            if (!empty($mentions)) {
                $validated['mentions'] = $mentions;
            }
        }

        $comment->update($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Komentar berhasil diupdate',
                'comment' => $comment->fresh()->load('user')
            ]);
        }

        return redirect()->back()->with('success', 'Komentar berhasil diupdate');
    }

    /**
     * Delete comment
     */
    public function destroy(Comment $comment)
    {
        // Check authorization
        if (!$comment->canDelete()) {
            abort(403, 'Anda tidak dapat menghapus komentar ini');
        }

        // Delete attachments
        if ($comment->hasAttachments) {
            foreach ($comment->attachmentList as $filename) {
                Storage::disk('public')->delete('comment_attachments/' . $filename);
            }
        }

        $comment->delete();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Komentar berhasil dihapus'
            ]);
        }

        return redirect()->back()->with('success', 'Komentar berhasil dihapus');
    }

    /**
     * Reply to comment
     */
    public function reply(Request $request, Comment $comment)
    {
        $validated = $request->validate([
            'comment_text' => 'required|string'
        ]);

        $reply = $comment->reply($validated['comment_text'], Auth::id());

        // Extract mentions
        $mentions = Comment::extractMentions($validated['comment_text']);
        if (!empty($mentions)) {
            $reply->update(['mentions' => $mentions]);
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Balasan berhasil ditambahkan',
                'comment' => $reply->load('user')
            ]);
        }

        return redirect()->back()->with('success', 'Balasan berhasil ditambahkan');
    }

    /**
     * Mark feedback/question as resolved
     */
    public function markResolved(Comment $comment)
    {
        if (!in_array($comment->type, ['feedback', 'question'])) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya feedback dan pertanyaan yang bisa ditandai selesai'
            ], 400);
        }

        $comment->markAsResolved();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Ditandai sebagai selesai'
            ]);
        }

        return redirect()->back()->with('success', 'Ditandai sebagai selesai');
    }

    /**
     * Mark feedback/question as open
     */
    public function markOpen(Comment $comment)
    {
        $comment->markAsOpen();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Ditandai sebagai terbuka'
            ]);
        }

        return redirect()->back()->with('success', 'Ditandai sebagai terbuka');
    }

    /**
     * Get comments for kegiatan (AJAX)
     */
    public function getComments(Kegiatan $kegiatan)
    {
        $comments = $kegiatan->comments()
            ->with(['user', 'replies.user'])
            ->latest()
            ->get();

        return response()->json([
            'comments' => $comments,
            'total' => $comments->count()
        ]);
    }

    /**
     * Get recent comments (for dashboard widget)
     */
    public function getRecent()
    {
        $user = Auth::user();

        $query = Comment::with(['kegiatan', 'user'])
            ->topLevel()
            ->recent(7);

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

        $recentComments = $query->orderBy('created_at', 'desc')->limit(10)->get();

        return response()->json([
            'comments' => $recentComments
        ]);
    }

    /**
     * Download attachment
     */
    public function downloadAttachment($filename)
    {
        $path = 'comment_attachments/' . $filename;

        if (!Storage::disk('public')->exists($path)) {
            abort(404, 'File tidak ditemukan');
        }

        return Storage::disk('public')->download($path);
    }
}
