<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    protected $fillable = ['user_id', 'type', 'message', 'link', 'read_at'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isUnread(): bool
    {
        return $this->read_at === null;
    }

    /** Store a notification for a user (FR-NOTI-01). */
    public static function notify(User $user, string $type, string $message, ?string $link = null): self
    {
        return static::create([
            'user_id' => $user->id,
            'type' => $type,
            'message' => $message,
            'link' => $link,
        ]);
    }
}
