<div class="row">
    <div class="col-12">
        <h5 class="mb-3"><i class="bi bi-chat-dots"></i> Diskusi & Feedback</h5>

        <!-- Add Comment Form -->
        <div class="card mb-4">
            <div class="card-body">
                <form id="addCommentForm">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Tipe Komentar</label>
                        <select class="form-select" name="type" required>
                            <option value="comment">💬 Comment (diskusi umum)</option>
                            <option value="feedback">📢 Feedback (masukan pimpinan)</option>
                            <option value="question">❓ Question (pertanyaan)</option>
                            <option value="update">🔄 Update (informasi terbaru)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Komentar</label>
                        <textarea class="form-control" name="comment_text" rows="3" 
                                  placeholder="Tulis komentar atau feedback... (gunakan @username untuk mention)" required></textarea>
                        <small class="text-muted">
                            💡 Tips: Gunakan @username untuk mention user lain (contoh: @budi_santoso)
                        </small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Lampiran (optional)</label>
                        <input type="file" class="form-control" name="attachments[]" multiple>
                        <small class="text-muted">Max 5MB per file</small>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send"></i> Kirim Komentar
                    </button>
                </form>
            </div>
        </div>

        <!-- Comments List -->
        <div id="commentsList">
            @forelse($kegiatan->comments as $comment)
            <div class="comment-item mb-3" id="comment-{{ $comment->id }}">
                <div class="card">
                    <div class="card-body">
                        <!-- Comment Header -->
                        <div class="d-flex align-items-start mb-2">
                            <div class="user-avatar me-3">
                                {{ $comment->user->initials }}
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <strong>{{ $comment->user->nama }}</strong>
                                        <span class="text-muted small">
                                            • {{ $comment->user->namaRoleLengkap }}
                                            • {{ $comment->timeAgo }}
                                        </span>
                                        @if($comment->isEdited)
                                        <span class="badge bg-secondary">Edited</span>
                                        @endif
                                    </div>
                                    <span class="badge bg-{{ $comment->typeColor }}">
                                        <i class="bi {{ $comment->typeIcon }}"></i>
                                        {{ ucfirst($comment->type) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Comment Text -->
                        <div class="comment-text mb-2">
                            {!! $comment->formattedText !!}
                        </div>

                        <!-- Attachments -->
                        @if($comment->hasAttachments)
                        <div class="attachments mb-2">
                            @foreach($comment->attachmentList as $filename)
                            <a href="{{ route('comments.attachment', $filename) }}" class="btn btn-sm btn-outline-secondary me-1" download>
                                <i class="bi bi-paperclip"></i> {{ $filename }}
                            </a>
                            @endforeach
                        </div>
                        @endif

                        <!-- Comment Actions -->
                        <div class="comment-actions">
                            <button class="btn btn-sm btn-link" onclick="showReplyForm({{ $comment->id }})">
                                <i class="bi bi-reply"></i> Balas
                            </button>

                            @if($comment->canEdit())
                            <button class="btn btn-sm btn-link" onclick="editComment({{ $comment->id }})">
                                <i class="bi bi-pencil"></i> Edit
                            </button>
                            @endif

                            @if($comment->canDelete())
                            <button class="btn btn-sm btn-link text-danger" onclick="deleteComment({{ $comment->id }})">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                            @endif

                            @if(in_array($comment->type, ['feedback', 'question']) && $comment->status === 'open')
                            <button class="btn btn-sm btn-success" onclick="markResolved({{ $comment->id }})">
                                <i class="bi bi-check-circle"></i> Tandai Selesai
                            </button>
                            @elseif($comment->status === 'resolved')
                            <span class="badge bg-success">
                                <i class="bi bi-check-circle"></i> Resolved
                            </span>
                            @endif
                        </div>

                        <!-- Reply Form (Hidden by default) -->
                        <div class="reply-form mt-3" id="reply-form-{{ $comment->id }}" style="display: none;">
                            <form onsubmit="submitReply(event, {{ $comment->id }})">
                                @csrf
                                <div class="input-group">
                                    <textarea class="form-control" name="comment_text" rows="2" 
                                              placeholder="Tulis balasan..." required></textarea>
                                    <button class="btn btn-primary" type="submit">
                                        <i class="bi bi-send"></i> Kirim
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Replies -->
                        @if($comment->replies->count() > 0)
                        <div class="replies mt-3 ms-4">
                            @foreach($comment->replies as $reply)
                            <div class="reply-item card mb-2">
                                <div class="card-body py-2">
                                    <div class="d-flex align-items-start">
                                        <div class="user-avatar-sm me-2">
                                            {{ $reply->user->initials }}
                                        </div>
                                        <div class="flex-grow-1">
                                            <div>
                                                <strong class="small">{{ $reply->user->nama }}</strong>
                                                <span class="text-muted small">• {{ $reply->timeAgo }}</span>
                                            </div>
                                            <div class="small">{!! $reply->formattedText !!}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="bi bi-chat-dots fs-1 text-muted"></i>
                    <h5 class="mt-3">Belum Ada Komentar</h5>
                    <p class="text-muted">Jadilah yang pertama memberikan komentar atau feedback</p>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</div>

@push('styles')
<style>
.comment-item {
    animation: fadeIn 0.3s;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

.user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #007bff;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 14px;
}

.user-avatar-sm {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: #6c757d;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 12px;
}

.mention {
    color: #007bff;
    font-weight: 600;
    text-decoration: none;
}

.mention:hover {
    text-decoration: underline;
}

.replies {
    border-left: 3px solid #e9ecef;
    padding-left: 10px;
}
</style>
@endpush

@push('scripts')
<script>
// Add Comment Form Submit
document.getElementById('addCommentForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('{{ route("comments.store", $kegiatan->id) }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Error: ' + (data.message || 'Failed to add comment'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to add comment');
    });
});

// Show Reply Form
function showReplyForm(commentId) {
    const replyForm = document.getElementById(`reply-form-${commentId}`);
    replyForm.style.display = replyForm.style.display === 'none' ? 'block' : 'none';
}

// Submit Reply
function submitReply(event, commentId) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    
    fetch(`/comments/${commentId}/reply`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to add reply');
    });
}

// Edit Comment
function editComment(commentId) {
    // Implement edit functionality
    alert('Edit feature coming soon');
}

// Delete Comment
function deleteComment(commentId) {
    if (!confirm('Hapus komentar ini?')) return;
    
    fetch(`/comments/${commentId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}

// Mark Resolved
function markResolved(commentId) {
    fetch(`/comments/${commentId}/resolve`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}
</script>
@endpush
