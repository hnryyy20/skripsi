<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'kegiatan_id',
        'user_id',
        'parent_id',
        'comment_text',
        'attachments',
        'type',
        'mentions',
        'status'
    ];

    protected $casts = [
        'mentions' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Relationships
     */
    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parent()
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(Comment::class, 'parent_id')->latest();
    }

    /**
     * Scopes
     */
    public function scopeTopLevel($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeResolved($query)
    {
        return $query->where('status', 'resolved');
    }

    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    /**
     * Accessors
     */
    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    public function getIsEditedAttribute()
    {
        return $this->created_at != $this->updated_at;
    }

    public function getTypeIconAttribute()
    {
        $icons = [
            'comment' => 'bi-chat-dots',
            'feedback' => 'bi-megaphone',
            'question' => 'bi-question-circle',
            'update' => 'bi-arrow-repeat'
        ];

        return $icons[$this->type] ?? 'bi-chat-dots';
    }

    public function getTypeColorAttribute()
    {
        $colors = [
            'comment' => 'primary',
            'feedback' => 'warning',
            'question' => 'info',
            'update' => 'success'
        ];

        return $colors[$this->type] ?? 'secondary';
    }

    public function getHasAttachmentsAttribute()
    {
        return !empty($this->attachments);
    }

    public function getAttachmentListAttribute()
    {
        if (empty($this->attachments)) {
            return [];
        }

        return explode(',', $this->attachments);
    }

    /**
     * Methods
     */
    public function canEdit($userId = null)
    {
        $userId = $userId ?? auth()->id();
        return $this->user_id === $userId;
    }

    public function canDelete($userId = null)
    {
        $userId = $userId ?? auth()->id();
        $user = User::find($userId);
        
        // Owner can delete, or admin/kadis/kabid can delete
        return $this->user_id === $userId || 
               ($user && ($user->isAdmin() || $user->isKadis() || $user->isKabid()));
    }

    public function reply($commentText, $userId = null)
    {
        $userId = $userId ?? auth()->id();

        return self::create([
            'kegiatan_id' => $this->kegiatan_id,
            'user_id' => $userId,
            'parent_id' => $this->id,
            'comment_text' => $commentText,
            'type' => 'comment'
        ]);
    }

    public function markAsResolved()
    {
        return $this->update(['status' => 'resolved']);
    }

    public function markAsOpen()
    {
        return $this->update(['status' => 'open']);
    }

    /**
     * Auto-create notifications for mentions
     */
    protected static function boot()
    {
        parent::boot();

        static::created(function ($comment) {
            // Notify kegiatan owner
            if ($comment->kegiatan && $comment->kegiatan->penanggungJawab) {
                $owner = $comment->kegiatan->penanggungJawab;
                if ($owner->id !== $comment->user_id) {
                    Notification::createCommentNotification(
                        $comment->kegiatan,
                        $owner,
                        $comment->user
                    );
                }
            }

            // Notify mentioned users
            if (!empty($comment->mentions)) {
                foreach ($comment->mentions as $userId) {
                    if ($userId != $comment->user_id) {
                        $user = User::find($userId);
                        if ($user) {
                            Notification::create([
                                'user_id' => $userId,
                                'kegiatan_id' => $comment->kegiatan_id,
                                'type' => 'comment_received',
                                'title' => 'Anda Disebutkan',
                                'message' => "{$comment->user->nama} menyebutkan Anda dalam komentar.",
                                'priority' => 'low'
                            ]);
                        }
                    }
                }
            }

            // Notify parent comment owner for replies
            if ($comment->parent_id) {
                $parentComment = $comment->parent;
                if ($parentComment && $parentComment->user_id !== $comment->user_id) {
                    Notification::create([
                        'user_id' => $parentComment->user_id,
                        'kegiatan_id' => $comment->kegiatan_id,
                        'type' => 'comment_received',
                        'title' => 'Balasan Komentar',
                        'message' => "{$comment->user->nama} membalas komentar Anda.",
                        'priority' => 'low'
                    ]);
                }
            }
        });
    }

    /**
     * Helper untuk extract mentions dari text
     */
    public static function extractMentions($text)
    {
        preg_match_all('/@(\w+)/', $text, $matches);
        
        if (empty($matches[1])) {
            return [];
        }

        // Get user IDs from usernames or NIPs
        $userIds = User::whereIn('nip', $matches[1])
                      ->orWhereIn('email', $matches[1])
                      ->pluck('id')
                      ->toArray();

        return $userIds;
    }

    /**
     * Helper untuk format comment text dengan mentions
     */
    public function getFormattedTextAttribute()
    {
        $text = $this->comment_text;

        // Replace @mentions dengan links
        if (!empty($this->mentions)) {
            foreach ($this->mentions as $userId) {
                $user = User::find($userId);
                if ($user) {
                    $text = preg_replace(
                        '/@' . $user->nip . '\b/',
                        '<a href="#" class="mention">@' . $user->nama . '</a>',
                        $text
                    );
                }
            }
        }

        return $text;
    }
}
