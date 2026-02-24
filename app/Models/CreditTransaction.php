<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CreditTransaction extends Model
{
    protected $table = 'credit_transactions';

    protected $fillable = [
        'user_id',
        'amount',
        'type',
        'source',
        'reference_id',
        'description',
    ];

    protected $casts = [
        'amount' => 'integer',
    ];

    /* ==========================
     |  RELATIONSHIPS
     | ========================== */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /* ==========================
     |  SCOPES (QUERY HELPERS)
     | ========================== */

    /**
     * Filter by user
     */
    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Only credit earned (+)
     */
    public function scopeEarned(Builder $query): Builder
    {
        return $query->where('amount', '>', 0);
    }

    /**
     * Only credit spent (-)
     */
    public function scopeSpent(Builder $query): Builder
    {
        return $query->where('amount', '<', 0);
    }

    /**
     * Filter by transaction type
     */
    public function scopeType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    /**
     * Filter by source
     */
    public function scopeSource(Builder $query, string $source): Builder
    {
        return $query->where('source', $source);
    }

    /**
     * Filter by reference id
     */
    public function scopeReference(Builder $query, string $referenceId): Builder
    {
        return $query->where('reference_id', $referenceId);
    }

    /**
     * Latest first (default sorting)
     */
    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('created_at');
    }

    /**
     * Between dates
     */
    public function scopeBetweenDates(
        Builder $query,
        string $from,
        string $to
    ): Builder {
        return $query->whereBetween('created_at', [$from, $to]);
    }

    /* ==========================
     |  HELPERS / ACCESSORS
     | ========================== */

    public function isCredit(): bool
    {
        return $this->amount > 0;
    }

    public function isDebit(): bool
    {
        return $this->amount < 0;
    }
}
