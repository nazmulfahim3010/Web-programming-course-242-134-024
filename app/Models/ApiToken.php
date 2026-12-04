<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ApiToken extends Model
{
    use HasFactory;

    public const PREFIX = 'flk_';

    protected $fillable = ['user_id', 'name', 'token_hash', 'last_used_at'];

    protected $hidden = ['token_hash'];

    protected function casts(): array
    {
        return ['last_used_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Creates a token for the user and returns [model, plainTextToken].
     * The plain text is never stored, so it can only be shown to the user once.
     *
     * @return array{0: ApiToken, 1: string}
     */
    public static function issue(User $user, string $name): array
    {
        $plain = self::PREFIX.Str::random(40);

        $token = $user->apiTokens()->create([
            'name' => $name,
            'token_hash' => self::hash($plain),
        ]);

        return [$token, $plain];
    }

    /** Finds the token that belongs to a plain text value, or null. */
    public static function findByPlain(string $plain): ?self
    {
        if (! str_starts_with($plain, self::PREFIX)) {
            return null;
        }

        return self::with('user')->where('token_hash', self::hash($plain))->first();
    }

    public static function hash(string $plain): string
    {
        return hash('sha256', $plain);
    }
}
