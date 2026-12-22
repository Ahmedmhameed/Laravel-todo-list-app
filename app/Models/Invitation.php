<?php

namespace App\Models;

use App\Enums\MemberRole;
use Database\Factories\InvitationFactory;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Hidden(['token'])]
class Invitation extends Model
{
    /** @use HasFactory<InvitationFactory> */
    use HasFactory;

    protected $fillable = [
        'team_id',
        'email',
        'role',
        'token',
        'expires_at',
        'accepted_at',
        'revoked_at',
        'declined_at',
        'invited_by',
    ];

    /**
     * The unhashed token. Only set on the instance returned when an invitation
     * is issued, so it can be mailed once. It is never stored.
     */
    public ?string $plainToken = null;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string|class-string>
     */
    protected function casts(): array
    {
        return [
            'role' => MemberRole::class,
            'expires_at' => 'datetime',
            'accepted_at' => 'datetime',
            'revoked_at' => 'datetime',
            'declined_at' => 'datetime',
        ];
    }

    public static function hashToken(string $plainToken): string
    {
        return hash('sha256', $plainToken);
    }

    public static function findByPlainToken(string $plainToken): ?self
    {
        return static::query()->where('token', static::hashToken($plainToken))->first();
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function isAccepted(): bool
    {
        return $this->accepted_at !== null;
    }

    /**
     * Revoked, declined and accepted invitations are over for good. Expired ones are
     * over until a manager resends them.
     */
    public function isClosed(): bool
    {
        return $this->accepted_at !== null || $this->revoked_at !== null || $this->declined_at !== null;
    }

    public function isPending(): bool
    {
        return ! $this->isClosed() && ! $this->isExpired();
    }

    /**
     * @return 'pending'|'expired'|'accepted'|'revoked'|'declined'
     */
    public function status(): string
    {
        return match (true) {
            $this->revoked_at !== null => 'revoked',
            $this->declined_at !== null => 'declined',
            $this->accepted_at !== null => 'accepted',
            $this->isExpired() => 'expired',
            default => 'pending',
        };
    }

    /**
     * @param  Builder<Invitation>  $query
     */
    public function scopePending(Builder $query): void
    {
        $query->whereNull('accepted_at')->whereNull('revoked_at')->whereNull('declined_at')->where('expires_at', '>', now());
    }

    /**
     * @return BelongsTo<Team, $this>
     */
    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function inviter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'invited_by');
    }
}
